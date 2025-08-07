<?php

namespace app\services\agency;
use app\model\agency\Agency;
use app\model\agency\AgencyScore;
use app\model\agency\AgencyCoin;
use app\model\agency\AgencyUpgradeLog;
use app\services\BaseServices;
use app\services\other\QrcodeServices;
use app\services\order\StoreOrderServices;
use app\services\order\StoreOrderCartInfoServices;
use app\services\agency\AgencyScoreServices;
use think\facade\Db;
use crmeb\exceptions\AdminException;

class AgencyServices extends BaseServices{

    /**
     * 获取列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function getList($map,$page = 1,$limit = 10){
        $where = [];
        // $where[] = ['manager_level','=',0];
        $where[] = ['status','=',1];
        if(isset($map['level']) && $map['level'] != 0){
            $where[] = ['level','=',$map['level']];
        }
        $list = Agency::with('user')->where($where)->page($page,$limit)->select();
        foreach ($list as $key => $value) {
            $list[$key]['city_name'] = Db::name('city_area')->where('id',(int)$value['city'])->value('name');
            $list[$key]['province_name'] = Db::name('city_area')->where('id',(int)$value['province'])->value('name');
        }
        $total = Agency::with('user')->where($where)->count();
        //获取金币和积分余额
        foreach ($list as $key => $value) {
            $list[$key]['coin'] = $this->findCoinBalance($value['id']);
            $list[$key]['score'] = $this->findScoreBalance($value['id']);
            if ($value['level'] == 1) {
                $levelName = '庄主';
            }elseif($value['level'] == 2){
                $levelName = '合伙人';
            }else{
                $levelName = '';
            }
            $list[$key]['level_name'] = $levelName;
        }
        return ['list'=>$list,'total'=>$total];
    }

    /**
     * 详情
     * @param int $id
     */
    public function info($id){
        return Agency::with('user')->find($id);
    }

    /**
     * 获取上级
     * @param int $uid
     */
    public function superior($uid){
        $parentId = Agency::where('uid',$uid)->value('parent_id');
        $info = Agency::find($parentId);
        return ['info'=>$info];
    }

    /**
     * 详情
     * @param int $id
     */
    public function infoByUid($uid){
        return Agency::where('uid',$uid)->find();
    }


    public function idByUid($uid){
        return Agency::where('uid',$uid)->value('id');
    }

    public function updateByUid($uid,$data){
        $info = Agency::where('uid',$uid)->find();
        $info->save($data);
    }

    /**
     * 更新或修改
     * @param array $data
     */
    public function update($data){
        //检查该市同等级是否已经有发起人
        $hasInitiator = Agency::where('city',$data['city'])->where('level',$data['level'])->where('initiator',1)->find();
        if($hasInitiator){
            throw new AdminException('该市同等级已经有发起人，不可重复添加');
        }
        if($data['id']){
            //更新
            $info = Agency::find($data['id']);
            $info->save($data);
        }else{
            //新增
            $agency = new Agency;
	    $data['recruit_url'] = $this->generateRecruitQr($data['uid']);
	    $data['consumer_url'] = $this->generateConsumerUrl($data['uid']);
            $agency->save($data);
        }
    }

    /**
     * 获取部分字段
     * @param int $id
     * @param string $fields
     */
    public function getFields($id,$fields = '*'){
        return Agency::field($fields)->where('id',$id)->find()->toArray();
    }

    /**
     * 生成对应的招募二维码
     * @param int $uid
     */
    public function generateRecruitQr($uid){
        $service = app()->make(QrcodeServices::class);
        $url = [];
        for($i=1;$i<4;$i++){
            $url[$i] = $service->getRoutineQrcodePath(1,$uid,11,[$i],false);
        }
        return json_encode($url);
    }

    /**
     * 生成对应的消费二维码
     * @param int $uid
     */
    public function generateConsumerUrl($uid){
        $service = app()->make(QrcodeServices::class);
        $url = $service->getRoutineQrcodePath(1,$uid,12,[],false);
        return $url;
    }


    public function updateRecruitUrl($uid){
        $r = $this->generateRecruitQr($uid);
        $agency = Agency::where('uid',$uid)->find();
        $agency->recruit_url = $r;
        $agency->save();
    }

    /**
     * 获取下级代理列表
     * @param int $id
     */
    public function subordinate($uid){
        $id = Agency::where('uid',$uid)->value('id');
        $list = Agency::where('parent_id',$id)->select();
	foreach ($list as $key => $value) {
	    $r = Agency::where('parent_id',$value['id'])->select();
            if(count($r)>=1){
                $list[$key]['children'] = $r;
            }
        }
        return ['list'=>$list];
    }


    /**
     * 获取下级
     * @param int $id
     */
    public function subs($id){
        $agencyId = Agency::where('uid',$id)->value('id');
        $list = Agency::where('parent_id',$agencyId)->select();
        if(count($list) == 0){
            return [];
        }
        foreach ($list as $key => $value) {
            $list[$key]['city_name'] = Db::name('city_area')->where('id',(int)$value['city'])->value('name');
            $list[$key]['province_name'] = Db::name('city_area')->where('id',(int)$value['province'])->value('name');
        }
        return $list;
    }


    /**
     * 获取首次投资款的配货信息，商品ID和数量
     * @param array $info   申请信息
     */
    public function findFirstInvestmentGoods($application){
        //找到配置的第一次投资后配货的商品
        $goodsId = get_sys_config('first_investment_goods');
        $level = $application['level'];
        $firstInvestmentAmount = get_sys_config('first_investment');
        $firstInvestmentAmount = json_decode($firstInvestmentAmount,true);
        $amount = $firstInvestmentAmount[$level];
        //找到不同代理级别看到的价格
        $price = Db::name('store_product_attr_value')->field('price_a,price_b,price_c')->where('id',$goodsId)->find();
        $qty = 0; //发货的数量
        switch ($level) {
            case 1:
                $qty = ceil(bcdiv(strval($amount),strval($price['price_a']),2));
                break;
            case 2:
                $qty = ceil(bcdiv(strval($amount),strval($price['price_b']),2));
                break;
            case 3:
                $qty = ceil(bcdiv(strval($amount),strval($price['price_c']),2));
                break;
            
            default:
                # code...
                break;
        }
        return ['product_id'=>$goodsId,'qty'=>$qty];
    }


    /**
     * 返回当前人员的等级
     * @param int $uid
     */
    public function getLevel($uid){
        return Agency::where('uid',$uid)->value('level');
    }


    /**
     * 回款升级
     */
    public function upgrade(){
        $cycle = get_sys_config('agency_upgrade_cycle');
        $upgradeAmount = get_sys_config('agency_upgrade_amount');
        //获取可以升级的代理
        $list = Agency::field('level,id,uid')->where('level','>',1)->select()->toArray();
        if(count($list)<1){
            return true;
        }
        $dateFrom = date("Y-m-d H:i:s",strtotime("-$cycle day"));
        $dateTo = date("Y-m-d H:i:s",time());
        foreach ($list as $item) {
            $levelIndex = strval($item['level']);
            $where = [];
            $where[] = ['uid','=',$item['uid']];
            $where[] = ['agency_id','=',$item['id']];
            $where[] = ['type','IN','1,2'];
            $where[] = ['create_time','>=',$dateFrom];
            $where[] = ['create_time','<=',$dateTo];
            $amount = AgencyScore::where($where)->sum('amount');
            if($amount >= intval($upgradeAmount[$levelIndex])){
                //执行升级
                $data = [
                    'agency_id'=>$item['id'],
                    'from_level'=>$item['level'],
                    'to_level'=>$item['level']-1, 
                ];
                $add = new AgencyUpgradeLog;
                $add->save($data);
                $upgrade = Agency::find($item['id']);
                $upgrade->level = $item['level']-1;
                $upgrade->save();
            }
        }
    }



    /**
     * 获取管理层列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function  managerList($map = [],$page = 1,$limit = 10){
        $where = [];
        $count = 0;
        $where[] = ['status','=',1];
        if(isset($map['manager_level']) && $map['manager_level'] != 0){
            $where[] = ['manager_level','=',$map['manager_level']];
            $list = Agency::with('user')->where($where)->order('id','desc')->select();
        }else{
            $list = Agency::with('user')->where('status',1)->order('id','desc')->select()->toArray();
            // $count = Agency::count();
            // $list = buildTree($list,0);
        }
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 新增或更新管理层
     * @param array $data
     */
    public function managerUpdate($data){
        if($data['id']){
            //更新
            $info = Agency::find($data['id']);
            $info->save($data);
        }else{
            //新增
            $add = new Agency;
            $data['recruit_url'] = $this->generateRecruitQr($data['uid']);
            $add->save($data);
        }
    }

    /**
     * 获取用户已经填写的提现信息
     * @param int $uid
     */
    public function withdrawInfo($uid){
        $info = Agency::field('bank,account,licence,bank_name')->where('uid',$uid)->find();
        return ['info'=>$info];
    }

    /**
     * 查询用户上级子公司管理列表
     * @param int $uid
     * @param string $field
     */
    public function parentManager($uid,$field = 'uid,manager_level'){
        return Agency::field($field)->where('uid',$uid)->select();
    }

    /**
     * 查询用户的父级信息
     * @param int $uid
     */
    public function parentInfo($uid){
        $pid = Agency::where('uid',$uid)->value('parent_id');
        if($pid > 0){
            $info = Agency::find($pid);
            return $info;
        }
        return false;
    }

    /**
     * 业绩数据
     * @param int $uid
     * @param string $type
     * @param string $fromDate
     * @param string $toDate
     */
    public function statistic($uid,$type = 'my',$fromDate = '',$toDate = ''){
        $info = ['sales'=>0,'scores'=>0];
        $where = [];
        $addTimeWhere = [];
        $createTimeWhere = [];
        $agency = Agency::where('uid',$uid)->find();
        $allAgency = Agency::select()->toArray();
        if($fromDate != ''){
            $addTimeWhere[] = ['add_time','>=',strtotime($fromDate)];
            $createTimeWhere[] = ['create_time','>=',$fromDate];
        }
        if($toDate != ''){
            $addTimeWhere[] = ['add_time','<=',strtotime($toDate)];
            $createTimeWhere[] = ['create_time','<=',$toDate];
        }
        if($type == 'my'){
            // $where[] = ['uid','=',$uid];
            if($agency['level'] == 1){
                $subUids = Agency::where('parent_id',$agency['id'])->where('level',2)->column('uid');
                array_push($subUids,$uid);
            }elseif($agency['level'] == 2){
                $subUids = [$uid];
            }
            $where[] = ['uid','IN',$subUids];
        }elseif($type == 'team'){
            // $where[] = ['uid','IN',$this->findShareTeamUids($agency['id'])];

            ////
            $zzList = Agency::where('parent_id',$agency['id'])->where('level',1)->select()->toArray();
            if(count($zzList) < 1){
                return ['list'=>[],'score_all'=>0];
            }
            $subUids = [];
            foreach($zzList as $item){
                $r = $this->findAllChildren($allAgency,$item['id']);
                $rst = $this->uidsFromArrary($r);
                $subUids = array_merge($subUids,$rst);
                array_push($subUids,$item['uid']);
            }
            $where['uid'] = ['IN',$subUids];

            ////
        }
        $sales = Db::name('store_order')->where($where)->where('paid',1)->where('status',2)->where('is_del',0)->where($addTimeWhere)->sum('pay_price');
        $info['sales'] = $sales;
        $info['scores'] = Db::name('agency_score')->where($where)->where($createTimeWhere)->whereIn('type','1,2,5')->sum('amount');
        //如果自己既不是总监也不是副总，则没有团队业绩积分
        if($type == 'team' && $agency['manager_level'] == 0){
            $info['scores'] = 0;
        }
        return $info;
    }

    /**
     * 业绩数据列表
     * @param int $uid
     * @param string $type
     * @param string $fromDate
     * @param string $toDate
     */
    public function statisticList($uid,$type = 'my',$fromDate = '',$toDate = ''){
	$where = [];
	$where['status'] = 10;  //已发货，已收货，待评价
	if($fromDate != ''){
	    $where['fromDate'] = strtotime($fromDate);
        }
        if($toDate != ''){
            $where['toDate'] = strtotime($toDate.' 23:59:59');
        }
	$agencyInfo = Agency::where('uid',$uid)->find();
        $orderService = app()->make(StoreOrderServices::class);
        $scoreService = app()->make(AgencyScoreServices::class);
        $hasTeam = $this->hasTeam($agencyInfo['id']);
        $allAgency = Agency::select()->toArray();
        if($type == 'my'){ //团队业绩
            //如果我是庄主，则返回我和我的合伙人，如果我是合伙人，则只返回我自己的
            if($agencyInfo['level'] == 1){
                $subUids = Agency::where('parent_id',$agencyInfo['id'])->where('level',2)->column('uid');
                array_push($subUids,$uid);
            }elseif($agencyInfo['level'] == 2){
                $subUids = [$uid];
	    }
	    //获取消费群
	    $consumers = Db::name('agency_consumer')->where('agency_id',$agencyInfo['id'])->column('consumer_id');
	    $subConsumers = $this->findConsumers($subUids); //获取下级代理的消费群
	    $subUids = array_merge($subUids,$consumers);
	    $subUids = array_merge($subUids,$subConsumers);

            $where['uid_in'] = ['IN',$subUids];

        }else{  //管理业绩
            //我直接管理的庄主，及其下级
            $zzList = Agency::where('parent_id',$agencyInfo['id'])->whereIn('level',[1,2])->select()->toArray();
            if(count($zzList) < 1){
                return ['list'=>[],'score_all'=>0];
            }
            $subUids = [];
	    foreach($zzList as $item){
		if($item['parent_id'] == $agencyInfo['id'] && $agencyInfo['level'] == 1 && $item['level'] == 2){
                    continue;
                }
                $r = $this->findAllChildren($allAgency,$item['id']);
		$rst = $this->uidsFromArrary($r);
		//找到消费群
                $rst = $this->findConsumers($rst);
                $subUids = array_merge($subUids,$rst);
                array_push($subUids,$item['uid']);
            }
            $where['uid_in'] = ['IN',$subUids];

        }
	$list = $orderService->getOrderList($where);
        $data = [];
        $score_all = 0;
	$sales_all = 0;
        foreach ($list['data'] as $key => $value){
            $obj = [];
            $obj['order_id'] = $value['order_id'];
            $obj['buyer_id'] = $value['uid'];
	    $obj['buyer_name'] = Agency::where('uid',$value['uid'])->value('name');
	    if(is_null($obj['buyer_name'])){
		$name = Db::name('user')->field('real_name,nickname')->where('uid',$value['uid'])->find();
                $obj['buyer_name'] = ($name['real_name'] != '')?$name['real_name']:$name['nickname'];
            }
            $obj['cart_info'] = [];
            $obj['share_info'] = [];
	    $obj['share_info'] = $scoreService->shareInfoDetailByOrder($value['id'],$agencyInfo['id'],$type);
            if($type == 'team' && $agencyInfo['manager_level'] == 0){
                $obj['share_info']['total'] = 0;
	    }
            $score_all += $obj['share_info']['total'];
            foreach ($value['cart_id'] as $k=>$oid){
                $r = Db::name('store_order_cart_info')->field('cart_info')->where('cart_id',$oid)->find();
                $obj['cart_info'][] = json_decode($r['cart_info'],true);
                $cartInfo = json_decode($r['cart_info'],true);
		$sales_all += floatval($cartInfo['productInfo']['attrInfo']['price']);
		$obj['cart_info'][$k]['add_time'] = $value['add_time'];
		/*
                if(isset($obj['cart_info'][$k]['add_time'])){
                    $obj['cart_info'][$k]['add_time'] = date('Y-m-d H:i:s',$obj['cart_info'][$k]['add_time']);
                }else{
                    $obj['cart_info'][$k]['add_time'] = date('Y-m-d H:i:s',$obj['cart_info'][$k]['productInfo']['add_time']);
		}
                */
            }
            array_push($data,$obj);
        }
        
        return ['list'=>$data,'score_all'=>round($score_all,2),'sales_all'=>$sales_all,'total_rows'=>count($list['data'])];
    }

    /**
     * 获取参与分润的团队UID，不包括自己
     * @param int $id
     */
    public function findShareTeamUidsBak($id){
        $list = Agency::select()->toArray();
        $r = $this->findAllChildrenAndParents($list,$id);
        $arr = [];
        foreach ($r as $item) {
            if($item['id'] != $id){
                array_push($arr,$item['uid']);
            }     
        }
        return implode(',',$arr);
    }

    /**
     * 获取参与分润的团队UID，不包括自己，从庄主开始
     * @param int $id
     */
    public function findShareTeamUids($id){
        // $self = Agency::find($id);
        // $subs = Agency::where('parent_id',$id)->where('level',2)->select();
        $list = Agency::select()->toArray();
        $r = $this->findAllChildren($list,$id);
        $arr = [];
        foreach ($r as $item){
            array_push($arr,$item['uid']);
        }
        return implode(',',$arr);
        
    }

    /**
     * 通过ID寻找子级和父级
     */
    public function findAllChildrenAndParents($array, $itemId) {
        $result = [];
        
        foreach ($array as $item) {
            if ($item['id'] == $itemId) {
                $result[] = $item;
                
                if ($item['parent_id'] != 0) {
                    $parentItems = $this->findAllChildrenAndParents($array, $item['parent_id']);
                    $result = array_merge($result, $parentItems);
                }
                
                $childrenItems = $this->findAllChildren($array, $item['id']);
                $result = array_merge($result, $childrenItems);
    
                break;
            }
        }
        
        return $result;
    }
    
    public function findAllChildren($array, $parentId, &$result = []) {
        foreach ($array as $item) {
            if ($item['parent_id'] == $parentId) {
                $result[] = $item;
                $this->findAllChildren($array, $item['id'], $result);
            }
        }
        
        return $result;
    }

    /**
     * 获取需要分润的用户ID
     */
    public function findAgencyShareList($uid = 0){
        if(!$uid){
            return [];
        }
        $list = [
            'zz'=>['uid'=>0,'exist'=>false],
            'partner'=>['uid'=>0,'exist'=>false],
            'dir'=>['uid'=>0,'exist'=>false],
            'vp'=>['uid'=>0,'exist'=>false],
	];
	$info = Agency::where('uid',$uid)->find();
	$arr = Agency::field('uid,id,level,manager_level,parent_id')->order('id','asc')->select()->toArray();
	$id = Agency::where('uid',$uid)->value('id');
	$r = getParentItems($arr,$id);
	$sort = array_column($r,'id');
	array_multisort($sort,SORT_ASC,$r);
        foreach($r as $item){
            if($item['level'] == 1){
                $list['zz'] = ['uid'=>$item['uid'],'exist'=>true];
	    }elseif($item['level'] == 2){
		if($info['level'] == 1){
                    if($item['parent_id'] == $id){
                        $list['partner'] = ['uid'=>$item['uid'],'exist'=>true];
                    }
                }else{
                    $list['partner'] = ['uid'=>$item['uid'],'exist'=>true];
                }
                //$list['partner'] = ['uid'=>$item['uid'],'exist'=>true];
            }
            if($item['manager_level'] == 1){
                $list['vp'] = ['uid'=>$item['uid'],'exist'=>true];
            }elseif($item['manager_level'] == 2){
                $list['dir'] = ['uid'=>$item['uid'],'exist'=>true];
            }
	}
	/*
        $a = Agency::where('uid',$uid)->find();
        if($a['level'] == 1){
            $list['zz']['uid'] = $a['uid'];
            $list['zz']['exist'] = true;
            if($a['manager_level'] == 0){
                $b = Agency::where('id',$a['parent_id'])->where('manager_level',2)->find();
                if($b){
                    $list['dir']['uid'] = $b['uid'];
                    $list['dir']['exist'] = true;
                    $bb = Agency::where('id',$b['parent_id'])->where('manager_level',1)->find();
                    if($bb){
                        $list['vp']['uid'] = $bb['uid'];
                        $list['vp']['exist'] = true;
                    }
                }else{
                    $c = Agency::where('id',$a['parent_id'])->where('manager_level',1)->find();
                    if($c){
                        $list['vp']['uid'] = $c['uid'];
                        $list['vp']['exist'] = true;
                    }
                }
            }elseif($a['manager_level'] == 2){
                $list['dir']['uid'] = $a['uid'];
                $list['dir']['exist'] = true;
                $b = Agency::where('id',$a['parent_id'])->where('manager_level',1)->find();
                if($b){
                    $list['vp']['uid'] = $b['uid'];
                    $list['vp']['exist'] = true;
                }
            }elseif($a['manager_level'] == 1){
                $list['vp']['uid'] = $a['uid'];
                $list['vp']['exist'] = true;
                $b = Agency::where('parent_id',$a['id'])->where('manager_level',2)->find();
                if($b){
                    $list['dir']['uid'] = $b['uid'];
                    $list['dir']['exist'] = true;
                }
            }
        }elseif($a['level'] == 2){
            $list['partner']['uid'] = $a['uid'];
            $list['partner']['exist'] = true;
            $b = Agency::where('id',$a['parent_id'])->where('level',1)->find();
            if($b){
                $list['zz']['uid'] = $b['uid'];
                $list['zz']['exist'] = true;
                $c = Agency::where('id',$b['parent_id'])->where('manager_level',2)->find();
                if($c){
                    $list['dir']['uid'] = $c['uid'];
                    $list['dir']['exist'] = true;
                    $d = Agency::where('id',$c['parent_id'])->where('manager_level',1)->find();
                    if($d){
                        $list['vp']['uid'] = $d['uid'];
                        $list['vp']['exist'] = true; 
                    }
                }else{
                    $d = Agency::where('id',$b['parent_id'])->where('manager_level',1)->find();
                    if($d){
                        $list['vp']['uid'] = $d['uid'];
                        $list['vp']['exist'] = true; 
                    }else{
                        if($b['manager_level'] == 2){
                            $list['dir']['uid'] = $b['uid'];
                            $list['dir']['exist'] = true;
                        }elseif($b['manager_level'] == 1){
                            $list['vp']['uid'] = $b['uid'];
                            $list['vp']['exist'] = true;
                        }
                    }
                }
	    }
	    if($a['manager_level'] == 2){
                $list['dir']['uid'] = $a['uid'];
                $list['dir']['exist'] = true;
	    }
	    if($a['manager_level'] == 1){
                $list['vp']['uid'] = $a['uid'];
                $list['vp']['exist'] = true;
            }
	}*/

        return $list;
    }

    public function hasTeam($id = 0){
        if(!$id){
            return false;
        }
        $r = Agency::where('parent_id',$id)->where('level',1)->select();
        if(count($r)>=1){
            return true;
        }else{
            return false;
        }
    }

    public function uidsFromArrary($array){
        $list = [];
        foreach($array as $item){
            array_push($list,$item['uid']);
        }
        return $list;
    }

    public function findConsumers($array){
        $list = [];
        foreach ($array as $key => $value) {
            $consumerUids = Db::name('agency_consumer')
                            ->where('agency_id','=',function($query)use($value){
                                $query->name('agency')->where('uid',$value)->field('id');
                            })->column('consumer_id');
            $list = array_merge($list,$consumerUids);
        }
        return array_merge($list,$array);

    }

    /**
     * 获取金币余额
     */
    public function findCoinBalance($agencyId){
        $r1 = AgencyCoin::where('agency_id',$agencyId)
                ->whereIn('trade_type',[0, 1, 3, 4])
                ->sum('amount');
        $r2 = AgencyCoin::where('agency_id',$agencyId)
                ->where('trade_type',2)
                ->sum('amount');
        return round($r1 - $r2,2);
    }

    /**
     * 获取积分余额
     */
    public function findScoreBalance($agencyId){
        $r1 = AgencyScore::where('agency_id',$agencyId)
                ->whereIn('type',[1,2,5])
                ->sum('amount');
        $r2 = AgencyScore::where('agency_id',$agencyId)
                ->whereIn('type',[3,4])
                ->sum('amount');
        if ($r1 && !$r2){
            return $r1;
        }elseif(!$r1 && !$r2){
            return 0;
        }else{
            return round($r1 - $r2,2);
        }
    }
}


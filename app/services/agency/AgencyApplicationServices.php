<?php

namespace app\services\agency;

use app\model\agency\AgencyApplication;
use app\model\agency\Agency;
use app\model\agency\AgencyCoin;
use app\model\user\User;
// use app\model\agency\AgencyScore;
use app\services\agency\AgencyScoreServices;
use app\services\agency\AgencyServices;
use app\services\user\UserServices;
use app\services\BaseServices;

class AgencyApplicationServices extends BaseServices{
    /**
     * 获取申请列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function applicationList($map = [],$page = 1,$limit = 10){
        $where = [];
        if(isset($map['name']) && $map['name'] != ''){
            $where[] = ['name','like','%'.$map['name'].'%'];
        }
        if(isset($map['status']) && $map['name'] != ''){
            $where[] = ['status','=',$map['status']];
        }
        if(isset($map['apply_type']) && $map['apply_type'] != ''){
            $where[] = ['apply_type','=',$map['apply_type']];
        }
        if(isset($map['uid']) && $map['uid'] > 0){
            $where[] = ['uid','=',$map['uid']];
	}
	$list = AgencyApplication::with('user')->where($where)->order(['status','create_time'=>'desc'])->page($page,$limit)->select();
        $userService = app()->make(UserServices::class);
        foreach($list as $k=>$v){
            $list[$k]['province_name'] = areaNameById($v['province']);
            $list[$k]['city_name'] = areaNameById($v['city']);
            // $r = $userService->getUserInfo($v['recommend_id'],'real_name');
            $list[$k]['recommend_name'] =User::where('uid',$v['recommend_id'])->value('real_name');
        }
        $count = AgencyApplication::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 获取申请内容详情
     * @param int $id
     */
    public function detail($id){
        $r = AgencyApplication::with('user')->find($id);
        $r['province_name'] = areaNameById($r['province']);
        $r['city_name'] = areaNameById($r['city']);
        if($r['recommend_id']){
            $userService = app()->make(UserServices::class);
            $res = $userService->getUserInfo($r['recommend_id'],'real_name');
            $r['recommend_name'] = $res['real_name'];
        }
        return $r;
    }

    /**
     * 审核申请
     * @param int $id
     * @param array $data
     */
    public function approve($id,$data){
        if($data['status'] == 1){
            $data['reject_reason'] = '';
        }
        $info = AgencyApplication::find($id);
        $info->save($data);
        if($data['status'] == 1){
            $this->afterApproval($info);
        }
    }

    /**
     * 通过后操作，包括设置层级，发放奖励金，写入代理表等
     * @param array $info 申请信息
     */
    public function afterApproval($info){
        if($info['level'] == 1 && $info['apply_type'] == 2){
	    // 如果被推荐人是顶级，给推荐人发放奖励金
            /*  没有奖励金了
            $bonus = get_sys_config('recommend_bonus');
            $scoreService = app()->make(AgencyScoreServices::class);
	    $scoreService->addScore($info['recommend_id'],(int)$bonus,2);
	     */
        }
	//当申请的等级不是顶级，被别人推荐，且推荐人的等级高于被推荐人等级，才设置层级关系
	/*
        if($info['apply_type'] == 2){
            $recommendUser = Agency::field('level,id,manager_level')->where('uid',$info['recommend_id'])->find();
            if($recommendUser['level'] < $info['level'] || $recommendUser['manager_level'] > 0){
                //这里判断父级
                $parentId = $recommendUser['id'];
                $info['parent_id'] = $parentId;
            }
	}
	 */
	if($info['apply_type'] == 2 && $info['recommend_id']>0){
            $recommendUser = Agency::field('level,id,manager_level')->where('uid',$info['recommend_id'])->find();
            $parentId = $recommendUser['id'];
            $info['parent_id'] = $parentId;
        }
        if($info['type'] == 1){
            //首次投资
            $agencyId = $this->addAgency($info);
            //$firstInvestment = get_sys_config('first_investment');
            //$firstInvestment = json_decode($firstInvestment,true);
	    //$amount = $firstInvestment[$info['level']];
	    $amount = floatval($info['remit_amount']);
            $coin = new AgencyCoin;
            $add = [
                'agency_id'=>$agencyId,
                'amount'=>$amount,
                'trade_type'=>0
            ];
            $coin->save($add);
        }else{
            //升级
            Agency::update(['level'=>$info['level']],['uid'=>$info['uid']]);
        }
    }


    /**
     * 审核通过后插入代理
     */
    public function addAgency($info){
        $agencyService = app()->make(AgencyServices::class);
        $data = [
            'parent_id'=>$info['recommend_id'],
            'name'=>$info['name'],
            'level'=>$info['level'],
	    'recruit_url'=>$agencyService->generateRecruitQr($info['uid']),
	    'consumer_url'=>$agencyService->generateConsumerUrl($info['uid']),
            'uid'=>$info['uid'],
            'initiator'=>0,
            'province'=>$info['province'],
            'city'=>$info['city'],
            'phone'=>$info['phone'],
            'status'=>1,
            'parent_id'=>$info['parent_id']??0,
            'licence'=>$info['licence']
        ];
        $agency = new Agency;
        $agency->save($data);
        return $agency->id;

    }

    /**
     * 新增
     */
    public function add($data){
        $info = new AgencyApplication;
	$info->save($data);
	//发送短信给财务
        $financeList = User::where('group_id',1)->where('delete_time',null)->select()->toArray();
        if(count($financeList)>=1){
            $finance = $financeList[0];
            event('notice.notice', [['phone' => $finance['phone']], 'new_agency']);
        }
    }

    /**
     * 查看改地区是否已经有发起人
     * @param int $level
     * @param string $city
     */
    public function checkInitiator($level,$city){
        $check = Agency::where('level',$level)->where('city',$city)->where('initiator',1)->find();
        return $check;
    }


    /**
     * 我的推荐
     */
    public function myRecommend($recommendUid,$page = 1,$limit = 10){
        $list = AgencyApplication::where('recommend_id',$recommendUid)->where('apply_type',2)->page($page,$limit)->select();
        foreach ($list as $item) {
            $item['name'] = User::where('uid',$item['uid'])->value('real_name');
        }
        $count = AgencyApplication::where('recommend_id',$recommendUid)->where('apply_type',2)->count();
        return ['list'=>$list,'total'=>$count];
    }

    public function pendingAppllication($uid){
        return AgencyApplication::where('uid',$uid)->where('status',0)->find();
    }

    /**
     * 获取用户当前的申请状态
     * @param int $uid
     */
    public function currentStatus($uid){
        $rst = [];
        $agency = Agency::where('uid',$uid)->find();
        $rst['is_agency'] = $agency?true:false;
        $app = AgencyApplication::where('uid',$uid)->where('status',0)->find();
        $rst['pending'] = $app?true:false;
        return ['info'=>$rst];
    }




}

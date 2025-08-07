<?php

namespace app\services\agency;
use app\services\BaseServices;
use app\model\agency\AgencyScore;
use app\model\agency\Agency;
use app\model\agency\AgencyCoin;
use app\model\user\User;
use think\facade\Db;


class AgencyScoreServices extends BaseServices{

    /**
     * 增加积分
     * @param int $agencyId
     * @param string $amount
     * @param int $orderId
     * @param int $type
     */
    public function add($agencyId,$amount,$orderId = 0,$type = 1){
        $uid = Agency::where('id',$agencyId)->value('uid');
        $add = new AgencyScore;
        $data = ['uid'=>$uid,'amount'=>$amount,'type'=>$type,'agency_id'=>$agencyId];
        if($type == 1){
            $data['order_id'] = $orderId;
        }
        $add->save($data);
        $user = User::find($uid);
        $user->integral = Db::raw('integral+'.$amount);
        $user->save();
    }

    /**
     * 增加积分
     * @param int $uid
     * @param int $amount
     * @param int $type
     */
    public function addScore($uid,$amount,$order_id = '',$label = '',$type = 1){
        $agencyId = Agency::where('uid',$uid)->value('id');
        $add = new AgencyScore;
        $data = ['uid'=>$uid,'amount'=>$amount,'type'=>$type,'agency_id'=>$agencyId,'order_id'=>$order_id,'label'=>$label];
        $add->save($data);

        $in = Db::name('agency_score')->where('uid',$uid)->whereIn('type','1,2,5')->sum('amount');
        $out = Db::name('agency_score')->where('uid',$uid)->whereIn('type','3,4')->sum('amount');
        $balance = $in - $out;
        Db::name('user')->where('uid',$uid)->update(['integral'=>$balance]);
    }


    /**
     * 积分列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function list($map = [],$page = 1,$limit = 10){
        $where = [];
        if($map['uid']){
            $where[] = ['uid','=',$map['uid']];
        }
        if($map['type'] && $map['flow'] == ''){
            $where[] = ['type','=',$map['type']];
        }
        if($map['flow'] == 'IN'){
            $where[] = ['type','IN','1,2'];
        }
        if($map['flow'] == 'OUT'){
            $where[] = ['type','IN','3,4'];
        }
        $list = AgencyScore::where($where)->order('id','desc')->page($page,$limit)->select();
        foreach ($list as $key => $value) {
            $list[$key]['real_name'] = User::where('uid',$value['uid'])->value('real_name');
        }
        $count = AgencyScore::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }


    /**
     * 查看积分是否足够
     * @param int $uid
     * @param int $score
     */
    public function checkSufficient($uid,$score){
        // $total = User::where('uid',$uid)->value('integral');
        $total = $this->availableScore($uid);
        if($total >= $score){
            return true;
        }else{
            return false;
        }
    }

    /**
     * 积分转金币
     * @param int $uid
     * @param int $score
     */
    public function toCoin($uid,$score){
        $agencyId = Agency::where('uid',$uid)->value('id');
        Db::transaction(function ()use($uid,$score,$agencyId){
            $data = ['uid'=>$uid,'amount'=>strval($score),'agency_id'=>$agencyId,'type'=>3];
            $add = new AgencyScore;
            $add->save($data);
            $coinData = ['agency_id'=>$agencyId,'amount'=>strval($score),'trade_type'=>4];
            $coin = new AgencyCoin;
            $coin->save($coinData);
            // $user = User::find($uid);
            // $user->integral = Db::raw('integral-'.$score);
            // $user->save();
            $oldScore = Db::name('user')->where('uid',$uid)->value('integral');
            $newScore = $oldScore - $score;
            Db::name('user')->where('uid',$uid)->update(['integral'=>$newScore]);
        });
    }

    /**
     * 通过订单ID查询信息
     */
    public function infoByOid($oid,$agencyId = 0){
        if($agencyId){
            return AgencyScore::where('order_id',$oid)->where('agency_id',$agencyId)->select();
        }else{
            return AgencyScore::where('order_id',$oid)->select();
        }
        
    }

    /**
     * 查看用户真实可用的积分
     * @param int $uid
     */
    public function availableScore($uid){
        $in = AgencyScore::where('uid',$uid)->whereIn('type','1,2,5')->sum('amount');
        $out = AgencyScore::where('uid',$uid)->whereIn('type','3,4')->sum('amount');
        return round(floatval($in-$out),2);
    }

    /**
     * 积分记录
     * @param array $map
     */
    public function log($map,$page = 1,$limit = 10){
        $where = [];
        if($map['agency_id']){
            $where[] = ['a.agency_id','=',$map['agency_id']];
        }
        if($map['date_from']){
            $where[] = ['c.add_time','>=',$map['date_from']];
        }
        if($map['date_to']){
            $where[] = ['c.add_time','<=',$map['date_to']];
        }
        $list = Db::name('agency_score')
                ->alias('a')
                ->field('a.amount,a.label,a.type,a.create_time,b.name,c.order_id')
                ->leftjoin('agency b','b.uid = a.uid')
                ->leftjoin('store_order c','a.order_id = c.id')
                ->where($where)
                ->order('a.create_time','desc')
                //->group('b.id')
                ->page($page,$limit)
		->select()
	        ->toArray();
        $total = Db::name('agency_score')
                ->alias('a')
                ->field('a.amount,a.label,a.type,a.create_time,b.name,c.order_id')
                ->leftjoin('agency b','b.uid = a.uid')
                ->leftjoin('store_order c','a.order_id = c.id')
                ->where($where)
                ->order('a.create_time','desc')
		->count();
        foreach ($list as $k=>$item) {
            switch ($item['type']) {
                case 1:
                    $list[$k]['type_name'] = '销售';
                    break;
                case 2:
                    $list[$k]['type_name'] = '推荐奖励';
                    break;
                case 3:
                    $list[$k]['type_name'] = '转金币';
                    break;
                case 4:
                    $list[$k]['type_name'] = '提现';
                    break;
                
                default:
                    # code...
                    break;
	    }
	}
	return ['list'=>$list,'total'=>$total];
    }

    public function shareInfoDetailByOrder($oid,$agencyId,$type = 'my'){
        if($type =='my'){
            $list = $this->infoByOid($oid,$agencyId);
        }else{
            $list = $this->infoByOid($oid);
        }
        $agencyInfo = Agency::find($agencyId);
        // $list = $this->infoByOid($oid,$agencyId);
        $info = ['total'=>0,'agency'=>[]];
        foreach($list as $k => $item){
            $info['agency'][] = ['label'=>$item['label'],'score'=>$item['amount']];
            if($type =='my'){
                $info['total'] += $item['amount'];
            }elseif($type =='team' && $agencyInfo['manager_level'] > 0){
                $a = Agency::find($item['agency_id']);
                // if($agencyInfo['manager_level'] == 1 && $item['label'] == '副总'){
                //     $info['total'] += $item['amount'];
                //     $zj = Agency::where('parent_id',$agencyInfo['id'])->where('manager_level',2)->find();
                //     if(!$zj){
                //         $v = Db::name('agency_score')->where('order_id',$item['order_id'])->where('label','总监')->value('amount');
                //         $info['total'] += $v;
                //     }
                // }
                // if($agencyInfo['manager_level'] == 2 && $item['label'] == '总监'){
                //     $info['total'] += $item['amount'];
                // }
                // $zz = Agency::where('parent_id',$agencyInfo['id'])->where('level',1)->find();
                // if(!$zz && $item['label'] == '庄主'){
                //     $info['total'] += $item['amount'];
                // }
                if($item['agency_id'] == $agencyId){
                    $info['total'] += $item['amount'];
                }
            }
            
        }
        $sumScores = [];
        foreach ($info['agency'] as $item) {
            if (isset($sumScores[$item['label']])) {
                $sumScores[$item['label']]['score_total'] += $item['score'];
                $sumScores[$item['label']]['count'] += 1;
            } else {
                $sumScores[$item['label']] = [
                    'score_total' => $item['score'],
                    'count' => 1,
                ];
            }
        }
        
        $outputArray = [];
        foreach ($sumScores as $label => $scores) {
            $outputArray[] = [
                'label' => $label,
                'score_total' => round($scores['score_total'],2),
                'count' => $scores['count'],
            ];
        }
        $arr = [];
        $arr['agency'] = $outputArray;
        $arr['total'] = round($info['total'],2);
        return $arr;
    }
}

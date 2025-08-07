<?php

namespace app\services\agency;
use app\services\BaseServices;
use app\model\order\StoreOrder;
use app\model\agency\AgencyPurchaseLog;
use app\model\agency\Agency;
use app\model\agency\AgencyScore;

class AgencyPurchaseLogServices extends BaseServices{

    /**
     * 获取列表
     */
    public function list($map,$page = 1,$limit = 10){
        $hasWhere = [];
        $where = [];
        if($map['level']){
            $hasWhere['level'] = $map['level'];
        }
        if($map['maganer_level']){
            $hasWhere['maganer_level'] = $map['maganer_level'];
        }
        if($map['type']){
            $where[] = ['type','=',$map['type']];
        }
        if($map['from_date']){
            $where[] = ['eb_agency_purchase_log.create_time','>=',$map['from_date']];
        }
        if($map['to_date']){
            $where[] = ['eb_agency_purchase_log.create_time','<=',$map['to_date']];
        }
        if($map['order_id']){
            $oid = StoreOrder::where('order_id','like','%'.$map['order_id'].'%')->value('id');
            $where[] = ['oid','=',$oid];
        }
        $list = AgencyPurchaseLog::with('agency')->hasWhere('agency',$hasWhere)->where($where)->order('id','desc')->page($page,$limit)->select();
        $data = [];
        foreach ($list as $key => $value) {
            $team = json_decode($value['team'],true);
            // $list[$key]['team'] = $this->matchName($team);
            // $list[$key]['team'] = $this->matchTeam($value['oid']);
            // $order = StoreOrder::where('id',$value['oid'])->find();
            // $list[$key]['order_id'] = $order['order_id']??'';
            // $list[$key]['pay_price'] = $order['pay_price']??'';

            $value['team'] = $this->matchTeam($value['oid']);
            $order = StoreOrder::where('id',$value['oid'])->find();
            $value['order_id'] = $order['order_id']??'';
            $value['pay_price'] = $order['pay_price']??'';
            if($map['share_uid']){
                $uids = $this->onlyUids($value['team']);
                if(in_array($map['share_uid'],$uids)){
                    array_push($data,$value);
                }
            }else{
                array_push($data,$value);
            }
            
        }
        
        $count = AgencyPurchaseLog::where($where)->count();
        return ['list'=>$data,'total'=>$count];
    }

    public function matchName($list){
        foreach ($list as $key => $value) {
            $list[$key]['name'] = Agency::where('id',$value['id'])->value('name');
        }
        return assoc_unique($list,'id');
    }

    public function onlyUids($arr){
        $uids = [];
        foreach($arr as $item){
            array_push($uids,$item['uid']);
        }
        return $uids;
    }

    /**
     * 返回购买当时，购买人的上下游关系及分润
     * @param int $oid
     * @return array
     */
    public function matchTeam($oid){
        $list = AgencyScore::field('amount,uid,agency_id,label')->where('order_id',$oid)->select()->toArray();
        foreach ($list as $key => $value) {
            $list[$key]['name'] = Agency::where('id',$value['agency_id'])->value('name');
        }
        return $list;
    }

    /**
     * 取消订单
     * @param int $oid
     * @param int $buyerId
     */
    public function cancelOrder($oid,$buyerId){
        $item = AgencyPurchaseLog::where('oid',$oid)->where('buyer_id',$buyerId)->find();
        if($item){
            $item->type = 3;
            $item->save();
        }
    }

}
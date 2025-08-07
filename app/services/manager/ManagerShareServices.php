<?php

namespace app\services\manager;
use app\model\manager\ManagerShare;
use app\model\agency\Agency;
use app\services\BaseServices;

class ManagerShareServices extends BaseServices{

    /**
     * 增加子公司管理层分润记录
     * @param int $uid
     * @param decimal $amount
     * @param int $order_id
     * @param string $desc
     */
    public function add($uid,$amount,$order_id,$desc = ''){
        $share = new ManagerShare;
        $data = [
            'uid'=>$uid,
            'amount'=>$amount,
            'agency_id'=>Agency::where('uid',$uid)->value('id'),
            'order_id'=>$order_id,
            'desc'=>$desc
        ];
        $share->save($data);
    }
}
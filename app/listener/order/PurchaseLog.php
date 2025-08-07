<?php
namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;
use app\model\agency\Agency;
use app\model\agency\AgencyPurchaseLog;
use app\services\agency\AgencyServices;

class PurchaseLog implements ListenerInterface{
    public function handle($event):void{
        [$uid,$oid,$type] = $event;
        $agencyInfo = Agency::where('uid',$uid)->find();
        $agencyList = Agency::field('id,parent_id,uid,level,manager_level,name')->select()->toArray();
        $service = app()->make(AgencyServices::class);
        $allParentAndChildren = $service->findAllChildrenAndParents($agencyList,$agencyInfo['id']);
        $data = [
            'buyer_id'=>$uid,
            'agency_id'=>$agencyInfo->id,
            'oid'=>$oid,
            'type'=>$type,
            'level'=>$agencyInfo->level,
            'manager_level'=>$agencyInfo->manager_level,
            'team'=>json_encode($allParentAndChildren)
        ];
        $log = new AgencyPurchaseLog;
        $log->save($data);


    }

}
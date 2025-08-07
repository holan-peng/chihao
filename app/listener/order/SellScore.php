<?php
namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;
use app\services\agency\AgencyScoreServices;
use app\services\agency\AgencyServices;
use think\facade\Db;

class SellScore implements ListenerInterface{
    public function handle($event):void{
        [$uid,$orderId] = $event;
        $cartInfo = Db::name('store_order_cart_info')->where('oid',$orderId)->value('cart_info');
        $cartInfo = json_decode($cartInfo,true);
        $attrInfo = $cartInfo['attrInfo'];
        $price_a = $attrInfo['price_a'];
        $price_b = $attrInfo['price_b'];
        $price_c = $attrInfo['price_c'];
        $level = Db::name('agency')->where('uid',$uid)->value('level');
        $parentId = Db::name('agency')->where('uid',$uid)->value('parent_id');
        $grandId = Db::name('agency')->where('uid',$parentId)->value('parent_id')??0;
        $scoreService = app()->make(AgencyScoreServices::class);
        $agencyService = app()->make(AgencyServices::class);
        /*
        switch ($level) {
            case 3:
                if($parentId){
                    $pLevel = $agencyService->getLevel($parentId);
                    if($pLevel == 2){
                        $amount = bcsub($price_c,$price_b);
                        $scoreService->add($parentId,$amount,$orderId);
                        if($grandId){
                            $amount = bcsub($price_b,$price_a);
                            $scoreService->add($grandId,$amount,$orderId);
                        }
                    }elseif($pLevel == 1){
                        $amount = bcsub($price_c,$price_a);
                        $scoreService->add($parentId,$amount,$orderId);
                    }
                    
                }
                break;
            case 2:
                if($parentId){
                    $amount = bcsub($price_b,$price_a);
                    $scoreService->add($parentId,$amount,$orderId);
                }
                break;
            
            default:
                # code...
                break;
        }
        */
        //新情况，没有第三级代理了
        if($level == 2 && $parentId){
            $amount = bcsub($price_b,$price_a);
            $scoreService->add($parentId,$amount,$orderId);
        }
    }
}
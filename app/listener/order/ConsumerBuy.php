<?php
namespace app\listener\order;
use crmeb\interfaces\ListenerInterface;
use app\model\agency\Agency;
use think\facade\Db;
use app\services\agency\AgencyScoreServices;
use app\services\agency\AgencyServices;


class ConsumerBuy implements ListenerInterface{
    public function handle($event):void{
        [$agencyId,$orderId] = $event;
        $agency = Agency::find($agencyId);
        $cartInfo = Db::name('store_order_cart_info')->field('cart_info')->where('oid',$orderId)->select();
        $scoreService = app()->make(AgencyScoreServices::class);
        $managerLabel = get_sys_config('manager_label');
        $managerLabel = json_decode($managerLabel,true);
        $dirShareRate = strPercentToDecimal($managerLabel['dir']['share']);  //总监分润比例,decimal
        $vpShareRate = strPercentToDecimal($managerLabel['vp']['share']);  //副总分润比例,decimal
        $agencyService = app()->make(AgencyServices::class);
        $shareList = $agencyService->findAgencyShareList($agency->uid);
        foreach ($cartInfo as $item){
            $cartInfo = json_decode($item['cart_info'],true);
            $num = $cartInfo['cart_num'];
            $attrInfo = $cartInfo['productInfo']['attrInfo'];
            $zzShare = bcmul(floatval($attrInfo['share_a']),$num,2);  //庄主分成
            $partnerShare = bcmul(floatval($attrInfo['share_b']),$num,2);  //合伙人分成
            $dirShare = bcmul(floatval($attrInfo['price']),$dirShareRate,2);
            $dirShare = bcmul($dirShare,$num,2);  //总监分成
            $vpShare = bcmul(floatval($attrInfo['price']),$vpShareRate,2);
            $vpShare = bcmul($vpShare,$num,2);  //副总分成

            /*
            if($agency['level'] == 1){
                //庄主
                $scoreService->addScore($agency['uid'],$zzShare,$orderId,'消费群');
            }else{
                //合伙人
                $scoreService->addScore($agency['uid'],$partnerShare,$orderId,'消费群');
            }
            if($agency['manager_level'] == 1){
                //副总
                $scoreService->addScore($agency['uid'],$vpShare,$orderId,'消费群');
            }elseif($agency['manager_level'] == 2){
                //总监
                $scoreService->addScore($agency['uid'],$dirShare,$orderId,'消费群');
            }
            */
            if($shareList['zz']['exist']){
                $scoreService->addScore($shareList['zz']['uid'],$zzShare,$orderId,'庄主');
            }else{
                if($shareList['dir']['exist']){
                    $scoreService->addScore($shareList['dir']['uid'],$zzShare,$orderId,'庄主');
                }elseif($shareList['vp']['exist']){
                    $scoreService->addScore($shareList['vp']['uid'],$zzShare,$orderId,'庄主');
                }
            }
            if($shareList['partner']['exist']){
                $scoreService->addScore($shareList['partner']['uid'],$partnerShare,$orderId,'合伙人');
            }else{
                if($shareList['zz']['exist']){
                    $scoreService->addScore($shareList['zz']['uid'],$partnerShare,$orderId,'合伙人');
                }elseif($shareList['dir']['exist']){
                    $scoreService->addScore($shareList['dir']['uid'],$partnerShare,$orderId,'合伙人');
                }elseif($shareList['vp']['exist']){
                    $scoreService->addScore($shareList['vp']['uid'],$partnerShare,$orderId,'合伙人');
                }
            }
            if($shareList['dir']['exist']){
                $scoreService->addScore($shareList['dir']['uid'],$dirShare,$orderId,'总监');
            }elseif($shareList['vp']['exist']){
                $scoreService->addScore($shareList['vp']['uid'],$dirShare,$orderId,'总监');
            }
            if($shareList['vp']['exist']){
                $scoreService->addScore($shareList['vp']['uid'],$vpShare,$orderId,'副总');
            }
        }
    }

}
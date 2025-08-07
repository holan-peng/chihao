<?php
namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;
use app\services\agency\AgencyServices;
use app\services\manager\ManagerShareServices;
use app\services\agency\AgencyScoreServices;
use think\facade\Db;
use think\facade\Log;

class ShareProfit implements ListenerInterface{
    public function handle($event):void{
        [$uid,$orderId] = $event;
        $agencyService = app()->make(AgencyServices::class);
        $agencyInfo = $agencyService->infoByUid($uid);
        $level = $agencyInfo['level'];
        $managerLevel = $agencyInfo['manager_level'];
        $agencyId = $agencyInfo['id'];
        $cartInfo = Db::name('store_order_cart_info')->field('cart_info')->where('oid',$orderId)->select();
        $scoreService = app()->make(AgencyScoreServices::class);
        $managerLabel = get_sys_config('manager_label');
        $managerLabel = json_decode($managerLabel,true);
        $dirShareRate = strPercentToDecimal($managerLabel['dir']['share']);  //总监分润比例,decimal
        $vpShareRate = strPercentToDecimal($managerLabel['vp']['share']);  //副总分润比例,decimal
        $shareList = $agencyService->findAgencyShareList($uid);
        foreach ($cartInfo as $item) {
            $cartInfo = json_decode($item['cart_info'],true);
            $num = $cartInfo['cart_num'];
            $attrInfo = $cartInfo['productInfo']['attrInfo'];
            $profit = 0;

            $zzShare = bcmul(floatval($attrInfo['share_a']),$num,2);  //庄主分成
            $partnerShare = bcmul(floatval($attrInfo['share_b']),$num,2);  //合伙人分成

            //兼容以前的配置
            //如果商品已经配置了总监和副总的分润，则直接适用，如果没有配置，则从全局配置获取
            if(isset($attrInfo['share_dir']) && isset($attrInfo['share_vp']) && $attrInfo['share_dir'] != 0 && $attrInfo['share_vp'] !=0){
                $dirShare = bcmul(floatval($attrInfo['share_dir']),$num,2);
                $vpShare = bcmul(floatval($attrInfo['share_vp']),$num,2);
            }else{
                $dirShare = bcmul(floatval($attrInfo['price']),$dirShareRate,2);
                $dirShare = bcmul($dirShare,$num,2);  //总监分成
                $vpShare = bcmul(floatval($attrInfo['price']),$vpShareRate,2);
                $vpShare = bcmul($vpShare,$num,2);  //副总分成
            }

            /*
            //如果是副总
            if($managerLevel == 1){
                $scoreService->addScore($uid,$vpShare,$orderId,'副总');
            }
            // 如果是总监
            if($managerLevel == 2){
                $scoreService->addScore($uid,$vpShare,$orderId,'总监');
            }
            // 如果是庄主
            if($level == 1){
                $scoreService->addScore($uid,$zzShare,$orderId,'庄主');
                //如果没有合伙人，就把钱给自己
                $partners = Db::name('agency')->where('parent_id',$agencyId)->where('level',2)->select();
                if(count($partners)<1){
                    $scoreService->addScore($uid,$partnerShare,$orderId,'合伙人');
                }
                //如果有父级
                if($agencyInfo['parent_id']){
                    //看看有没有总监
                    $r = Db::name('agency')->where('id',$agencyInfo['parent_id'])->where('manager_level',2)->find();
                    if($r){
                        $scoreService->addScore($r['uid'],$dirShare,$orderId,'总监');
                        //有总监的情况下，看看有没有副总
                        $rr = Db::name('agency')->where('id',$r['parent_id'])->where('manager_level',1)->find();
                        if($rr){
                            $scoreService->addScore($rr['uid'],$vpShare,$orderId,'副总');
                        }
                    }else{
                        //没有总监的情况下，看看有没有副总
                        $r = Db::name('agency')->where('id',$agencyInfo['parent_id'])->where('manager_level',1)->find();
                        if($r){
                            $scoreService->addScore($r['uid'],$vpShare,$orderId,'副总');
                        }
                    }
                }
            }
            // 如果是合伙人
            if($level == 1){
                $scoreService->addScore($uid,$partnerShare,$orderId,'合伙人');
                //看看有没有庄主
                $zz = Db::name('agency')->where('id',$agencyInfo['parent_id'])->where('level',1)->find();
                if($zz){
                    $scoreService->addScore($zz['uid'],$zzShare,$orderId,'庄主');

                }
            }
            */
            //============
            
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
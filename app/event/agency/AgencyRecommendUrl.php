<?php

namespace app\event\agency;

use think\facade\Db;
use app\services\other\QrcodeServices;

class FirstInvestmentGoods{
    public function handle($agencyId){
        $arr = [];
        $qr = app()->make(QrcodeServices::class);
        $siteUrl = get_sys_config('site_url');
        $arr['1'] = $qr->getWechatQrcodePath('agency_recommend_'.$agencyId,$siteUrl.'/test/url?level=1&agency_id='.$agencyId);
        $arr['2'] = $qr->getWechatQrcodePath('agency_recommend_'.$agencyId,$siteUrl.'/test/url?level=2&agency_id='.$agencyId);
        $arr['3'] = $qr->getWechatQrcodePath('agency_recommend_'.$agencyId,$siteUrl.'/test/url?level=3&agency_id='.$agencyId);
        $url = json_encode($arr);
        Db::name('agency')->where('id',$agencyId)->update(['recruit_url'=>$url]);

    }
}
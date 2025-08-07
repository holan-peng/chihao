<?php

//declare (strict_types=1);
namespace app\services\user;

use app\services\BaseServices;
use app\model\agency\Agency;
use app\model\agency\AgencyApplication;


use app\model\order\StoreOrder;



/**
 *
 * Class UserServices
 * @package app\services\user
 * @mixin UserDao
 */
class ReportServices extends BaseServices
{


    public function getReferral($userAgencyInfo)
    {

        $referral_num = Agency::where('parent_id', $userAgencyInfo['id'])->count();
        return $referral_num;
    }


    public function getDirectPerformance($userAgencyInfo)
    {




        $Direct = Agency::where('parent_id', $userAgencyInfo['id'])->field('uid')->select()->toArray();
        if (!$Direct)
            return 0;
        $DirectId = [];
        foreach ($Direct as $key => $value) {
            array_push($DirectId, $value['uid']);
        }
        $where['uid'] = $DirectId;
        $direct_performance_amount = StoreOrder::where($where)->where("FROM_UNIXTIME(pay_time,'%Y-%m')='" . date("Y-m", time()) . "'")->sum('pay_price');
        return $direct_performance_amount;
    }


    public function getTeamPerformance($userAgencyInfo)
    {


        switch ($userAgencyInfo['level']) {
            case 1:
                $uid = $userAgencyInfo['id'];
                break;
            case 2:
                $uid = $userAgencyInfo['parent_id'];
                break;
            case 3:
                $uid = Agency::where(['parent_id' => $userAgencyInfo['parent_id']])->value('uid');
                break;
        }
     

        $levelOne = Agency::where(['parent_id' => $uid])->select()->toArray();
      
     
        $levelOneId = [];
        $levelOneUId=[];
        if ($levelOne) {
            foreach ($levelOne as $key => $value) {
                array_push($levelOneId, $value['id']);
                array_push($levelOneUId, $value['uid']);
            }
        }

        $levelTwo = Agency::where(['parent_id' => $levelOneId])->field('id')->select()->toArray();
        $levelTwoId = [];
        if ($levelTwoId) {
            foreach ($levelTwo as $key => $value) {
                array_push($levelTwoId, $value['uid']);
               

            }
        }

        $uids = array_merge($levelOneUId, $levelTwoId);
        $team_performance_amount = 0;

        if ($uids) {
            $where['uid'] = $uids;
            $team_performance_amount = StoreOrder::where($where)->where("FROM_UNIXTIME(pay_time,'%Y-%m')='" . date("Y-m", time()) . "'")->sum('pay_price');
        }

        return $team_performance_amount;;
    }
}

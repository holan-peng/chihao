<?php

namespace app\services\agency;
use app\model\agency\AgencyWithdrawInfo;
use app\services\BaseServices;

class AgencyWithdrawInfoServices extends BaseServices{

    /**
     * 增加
     * @param array $data
     */
    public function add($data){
        $exist = AgencyWithdrawInfo::where('uid',$data['uid'])->find();
        if($exist){
            $exist->update($data);
        }else{
            $info = new AgencyWithdrawInfo;
            $info->save($data);
        }
        
    }

    /**
     * 获取已填写过的信息
     * @param int $uid
     */
    public function info($uid){
        $info = AgencyWithdrawInfo::where('uid',$uid)->find();
        return ['info'=>$info];
    }

}

<?php
/**
 * 这个文件暂时没有用
 */
namespace app\services\agency;

use app\model\agency\AgencyRecommend;
use app\model\user\User;
use app\model\agency\AgencyScore;
use app\services\BaseServices;
use think\facade\Db;

class AgencyRecommendServices extends BaseServices{

    /**
     * 插入推荐申请
     * @param array $data
     */
    public function add($data){
        $recommend = new AgencyRecommend;
        $recommend->save($data);
    }


    /**
     * 获取列表
     * @param int $status
     * @param int $page
     * @param int $limit
     */
    public function list($status = null,$page = 1,$limit = 10){
        $where = [];
        if(!is_null($status)){
            $where[] = ['status','=',$status];
        }
        $list = AgencyRecommend::where($where)->page($page,$limit)->select();
        $count = AgencyRecommend::where($where)->count();
        foreach ($list as $item) {
            $item['recommend_name'] = User::where('uid',$item['recommend_uid'])->value('real_name');
            $item['name'] = User::where('uid',$item['uid'])->value('real_name');
        }
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 审核
     * @param int $id
     * @param int $status
     * @param string $reject_reason
     */
    public function approve($id,$status,$reject_reason = ''){
        $info = AgencyRecommend::find($id);
        $update = ['status'=>$status];
        if($status == 2){
            $update['reject_reason'] = $reject_reason;
        }
        //如果通过了，给推荐人推荐奖励
        if($status == 1){
            $bonus = sys_config('recommend_bonus');
            $score = new AgencyScore;
            $score->save(['amount'=>$bonus,'uid'=>$info['recommend_uid'],'type'=>1]);
            $user = User::where('uid',$info['recommend_uid'])->find();
            $user->integral = Db::raw('integral+'.$bonus);
            $user->save();
        }
        $info->save($update);
    }

    /**
     * 我的推荐
     */
    public function myRecommend($recommendUid,$page = 1,$limit = 10){
        $list = AgencyRecommend::where('recommend_uid',$recommendUid)->page($page,$limit)->select();
        foreach ($list as $item) {
            $item['name'] = User::where('uid',$item['uid'])->value('real_name');
        }
        $count = AgencyRecommend::where('recommend_uid',$recommendUid)->count();
        return ['list'=>$list,'total'=>$count];
    }

}
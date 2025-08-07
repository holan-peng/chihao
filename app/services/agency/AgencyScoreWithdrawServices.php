<?php

namespace app\services\agency;
use app\services\BaseServices;
use app\model\agency\AgencyScoreWithdraw;
use app\model\agency\AgencyScore;
use app\model\user\User;
use think\facade\Db;

class AgencyScoreWithdrawServices extends BaseServices{


    /**
     * 增加提现记录
     * @param array $data
     */
    public function add($data){
        $add = new AgencyScoreWithdraw();
        $add->save($data);
    }

    /**
     * 获取信息
     * @param int $id
     */
    public function info($id){
        $r = AgencyScoreWithdraw::find($id);
        return $r;
    }

    /**
     * 列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function withdrawList($map,$page = 1,$limit = 10){
        $where = [];
        if(!is_null($map['status']) && $map['is_finish'] == 0){
            $where[] = ['status','=',$map['status']];
        }
        if(!is_null($map['is_paid'])){
            $where[] = ['is_paid','=',$map['is_paid']];
        }
        if($map['is_finish'] == 1){
            $where[] = ['status','IN','1,2'];
        }
        if($map['uid']){
            $where[] = ['uid','=',$map['uid']];
        }
        $list = AgencyScoreWithdraw::where($where)->order('id','desc')->page($page,$limit)->select();
        foreach ($list as $key => $value) {
            $list[$key]['real_name'] = User::where('uid',$value['uid'])->value('real_name');
        }
        $count = AgencyScoreWithdraw::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 审核提现
     * @param int $id
     * @param int $status
     * @param string $reject_reason
     */
    public function approve($id,$status,$reject_reason){
        $info = AgencyScoreWithdraw::find($id);
        $info->status = $status;
        $info->reject_reason = ($status < 2)?'':$reject_reason;
        $info->save();

        if($status == 1){
            $this->pay($id,date('Y-m-d',time()));
        }
        // $this->pay($id,date('Y-m-d',time()));

    }

    /**
     * 提现申请的详情
     * @param int $id
     */
    public function withdrawInfo($id){
        return AgencyScoreWithdraw::find($id);
    }

    /**
     * 积分支付
     * @param int $id
     * @param string $paid_time
     */
    public function pay($id,$paid_time){
        Db::transaction(function ()use($id,$paid_time) {
            $info = AgencyScoreWithdraw::find($id);
            $info->is_paid = 1;
            $info->paid_time = $paid_time;
            $info->save();
            $data = [
                'amount'=>$info->amount,
                'uid'=>$info->uid,
                'agency_id'=>$info->agency_id,
                'type'=>4,
                'withdraw_id'=>$id
            ];
            $add = new AgencyScore;
            $add->save($data);

            $oldScore = Db::name('user')->where('uid',$data['uid'])->value('integral');
            $newScore = $oldScore - $data['amount'];
            Db::name('user')->where('uid',$data['uid'])->update(['integral'=>$newScore]);
        });

    }

    /**
     * 查看是否有待审核的
     * @param int $uid
     * @return bool true 有待审核 false 无待审核
     */
    public function pending($uid){
        $r = AgencyScoreWithdraw::where('uid',$uid)->where('status',0)->select()->toArray();
        if(count($r)>=1){
            return true;
        }else{
            return false;
        }
    }

}
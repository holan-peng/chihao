<?php

namespace app\services\agency;
use app\services\BaseServices;
use app\model\agency\AgencyConsumer;
use app\model\user\User;

class AgencyConsumerServices extends BaseServices{

    /**
     * 代理绑定消费者
     * @param int $agencyId
     * @param int $consumerUid
     */
    public function bindAgency($agencyId,$consumerUid){
        $data = ['consumer_id'=>$consumerUid,'agency_id'=>$agencyId];
        $add = new AgencyConsumer;
        $add->save($data);
    }

    /**
     * 代理绑定消费者列表
     * @param array $map 
     * @param int $page
     * @param int $limit
     */
    public function list($map,$page,$limit){
        $where = [];
        if(isset($map['agency_id'])&&$map['agency_id']){
            $where['agency_id'] = $map['agency_id'];
        }
        $where['delete_time'] = null;
	$list = AgencyConsumer::with('agency')->where($where)->order('id','desc')->page($page,$limit)->select();
	foreach ($list as $key => $value) {
            $list[$key]['user'] = User::field('real_name,avatar')->where('uid',$value['consumer_id'])->find();
        }
        $count = AgencyConsumer::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 代理绑定消费者详情
     * @param int $id
     */
    public function info($id){
        $info = AgencyConsumer::with('agency')->find($id);
        return ['info'=>$info];
    }

    /**
     * 检查消费者是否已经被绑定
     * @param int $consumerId
     */
    public function ifBinded($consumerId){
        return AgencyConsumer::where('consumer_id',$consumerId)->find();
    }

}

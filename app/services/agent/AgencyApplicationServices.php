<?php

namespace app\services\agency;

use app\model\agency\AgencyApplication;
use app\model\agency\Agency;
use app\model\agency\AgencyCoin;
use app\model\user\User;
use app\services\user\UserServices;
use app\services\BaseServices;

class AgencyApplicationServices extends BaseServices{
    /**
     * 获取申请列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function applicationList($map = [],$page = 1,$limit = 10){
        $where = [];
        if(isset($map['name']) && $map['name'] != ''){
            $where[] = ['name','like','%'.$map['name'].'%'];
        }
        if(isset($map['status']) && $map['name'] != ''){
            $where[] = ['status','=',$map['status']];
        }
        if(isset($map['apply_type']) && $map['apply_type'] != ''){
            $where[] = ['apply_type','=',$map['apply_type']];
        }
        if(isset($map['uid']) && $map['uid'] > 0){
            $where[] = ['uid','=',$map['uid']];
        }
        $list = AgencyApplication::with('user')->where($where)->page($page,$limit)->select();
        $userService = app()->make(UserServices::class);
        foreach($list as $k=>$v){
            $list[$k]['province_name'] = areaNameById($v['province']);
            $list[$k]['city_name'] = areaNameById($v['city']);
            $r = $userService->getUserInfo($v['recommend_id'],'real_name');
            $list[$k]['recommend_name'] =$r['real_name'];
        }
        $count = AgencyApplication::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 获取申请内容详情
     * @param int $id
     */
    public function detail($id){
        $r = AgencyApplication::with('user')->find($id);
        $r['province_name'] = areaNameById($r['province']);
        $r['city_name'] = areaNameById($r['city']);
        if($r['recommend_id']){
            $userService = app()->make(UserServices::class);
            $res = $userService->getUserInfo($r['recommend_id'],'real_name');
            $r['recommend_name'] = $res['real_name'];
        }
        return $r;
    }

    /**
     * 审核申请
     * @param int $id
     * @param array $data
     */
    public function approve($id,$data){
        if($data['status'] == 1){
            $data['reject_reason'] = '';
        }
        $info = AgencyApplication::find($id);
        $info->save($data);
        if($data['status'] == 1){
            if($info['level'] > 1 && $info['apply_type'] == 2){
                //这里判断父级
                $parentId = Agency::where('uid',$info['recommend_id'])->value('id');
                $info['parent_id'] = $parentId;
            }
            $agencyId = $this->addAgency($info);
            event('app\event\AgencyRecommendUrl',$agencyId);
            $firstInvestment = get_sys_config('first_investment');
            $firstInvestment = json_decode($firstInvestment,true);
            $amount = $firstInvestment[$info['level']];
            $coin = new AgencyCoin;
            $add = [
                'agency_id'=>$agencyId,
                'amount'=>$amount,
                'trade_type'=>0
            ];
            $coin->save($add);
        }
    }

    /**
     * 审核通过后插入代理
     */
    public function addAgency($info){
        $data = [
            'parent_id'=>$info['recommend_id'],
            'name'=>$info['name'],
            'level'=>$info['level'],
            'recruit_url'=>'test',
            'uid'=>$info['uid'],
            'initiator'=>0,
            'province'=>$info['province'],
            'city'=>$info['city'],
            'phone'=>$info['phone'],
            'status'=>1,
            'parent_id'=>$info['parent_id']??0
        ];
        $agency = new Agency;
        $agency->save($data);
        return $agency->id;

    }

    /**
     * 新增
     */
    public function add($data){
        $info = new AgencyApplication;
        $info->save($data);
    }

    /**
     * 查看改地区是否已经有发起人
     * @param int $level
     * @param string $city
     */
    public function checkInitiator($level,$city){
        $check = Agency::where('level',$level)->where('city',$city)->where('initiator',1)->find();
        return $check;
    }


    /**
     * 我的推荐
     */
    public function myRecommend($recommendUid,$page = 1,$limit = 10){
        $list = AgencyApplication::where('recommend_id',$recommendUid)->where('apply_type',2)->page($page,$limit)->select();
        foreach ($list as $item) {
            $item['name'] = User::where('uid',$item['uid'])->value('real_name');
        }
        $count = AgencyApplication::where('recommend_id',$recommendUid)->where('apply_type',2)->count();
        return ['list'=>$list,'total'=>$count];
    }

    public function pendingAppllication($uid){
        return AgencyApplication::where('uid',$uid)->whereIn('status','0,2')->find();
    }




}
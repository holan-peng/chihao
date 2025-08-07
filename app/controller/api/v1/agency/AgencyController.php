<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyServices;

class AgencyController{
    protected $services;

    public function __construct(AgencyServices $services)
    {
        $this->services = $services;
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/:id/subs",
     *     description="下级代理",
     *     summary="下级代理",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="UID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function subordinate(Request $request){
	$uid = $request->route('id');
        if(!$uid){
            return app('json')->fail('缺少参数');
        }
        try {
            $info = $this->services->subordinate($uid);
            return app('json')->success('ok',$info);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/:uid/recruit_url",
     *     description="获取招募代理二维码",
     *     summary="获取招募代理二维码",
     *     @OA\Parameter(name="uid", in="path", @OA\Schema(type="integer"), required=true, description="代理UID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function getRecruitUrl(Request $request){
        // $uid = $request->route('uid');
        // if(!$uid){
        //     return app('json')->fail('缺少参数');
        // }
        $uid = (int)$request->uid();
        try {
            $id = $this->services->idByUid($uid);
            $rst = $this->services->getFields($id,'recruit_url');
            return app('json')->success('ok',['url'=>json_decode($rst['recruit_url'],true)]);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/superior",
     *     description="我的上级",
     *     summary="我的上级",
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function superior(Request $request){
        $uid = (int)$request->uid();
        $info = $this->services->infoByUid($uid);
        /*
        if($info['level'] == 1){
            return app('json')->fail('该用户没有上级');
        }
        */
        try {
            $rst = $this->services->superior($uid);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    public function generateUrl(Request $request){
        $uid = $request->get('uid',0);
        if($uid == 0){
            return app('json')->fail('缺少参数');
        }
        $this->services->updateRecruitUrl($uid);
        return app('json')->success('ok');
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/withdraw/info",
     *     description="获取用户已经填写的提现信息",
     *     summary="获取用户已经填写的提现信息",
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function withdrawInfo(Request $request){
        $uid = (int)$request->uid();
        $rst = $this->services->withdrawInfo($uid);
        return app('json')->success('ok',$rst);
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/apply/notes",
     *     description="获取申请须知",
     *     summary="获取申请须知",
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function applyNotes(Request $request){
        $notes = get_sys_config('apply_notes');
        return app('json')->success('ok',['info'=>$notes]);
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/statistic",
     *     description="数据统计",
     *     summary="数据统计",
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="string"), required=false, description="my:我的业绩 team:团队业绩"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function statistic(Request $request){
        $type = $request->get('type','my');
        $uid = $request->uid();
        $fromDate = date('Y-m-01',time());
        $toDate =  date('Y-m-t',time());
        try {
            $rst = $this->services->statistic($uid,$type,$fromDate,$toDate);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/statistic/list",
     *     description="数据统计列表",
     *     summary="数据统计列表",
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="string"), required=false, description="my:我的业绩 team:团队业绩"),
     *     @OA\Parameter(name="from", in="query", @OA\Schema(type="string"), required=false, description="开始日期"),
     *     @OA\Parameter(name="to", in="query", @OA\Schema(type="string"), required=false, description="结束日期"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function statisticList(Request $request){
        $type = $request->get('type','my');
	$uid = (int)$request->uid();
	$fromDate = $request->get('from','');
        $toDate =  $request->get('to','');
        try {
            $rst = $this->services->statisticList($uid,$type,$fromDate,$toDate);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/consumer_url",
     *     description="获取消费二维码",
     *     summary="获取消费二维码",
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function getConsumerUrl(Request $request){
        $uid = (int)$request->uid();
        try {
	    $rst = $this->services->infoByUid($uid);
	    return app('json')->success('ok',[
                'url'=>$rst['consumer_url']??'',
                'name'=>$rst['name']??'',
            ]);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }

    }
}

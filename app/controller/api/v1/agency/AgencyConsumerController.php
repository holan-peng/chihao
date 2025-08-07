<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyConsumerServices;
use app\services\agency\AgencyServices;

class AgencyConsumerController{
    protected $services;
    public function __construct(AgencyConsumerServices $services)
    {
        $this->services = $services;
    }


    /**
     * @OA\Post(
     *      tags={"代理-消费者"},
     *      path="/api/agency/consumer/bind",
     *      description="代理绑定消费者",
     *      summary="代理绑定消费者",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"agency_uid"},
     *                  @OA\Property(property="agency_uid",type="integer",description="代理UID"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function bindAgency(Request $request){
        $agencyUid = $request->post('agency_uid');
        if(!$agencyUid){
            return app('json')->fail('参数有误');
        }
        $uid = (int)$request->uid();
        if(!$uid){
            return app('json')->fail('请先登录');
        }
        $agencyService = app()->make(AgencyServices::class);
        $agency = $agencyService->infoByUid($agencyUid);
        $agencyId = $agency->id;
        $has = $this->services->ifBinded($uid);
        if($has){
            return app('json')->success('您已绑定过代理，不可重复绑定');
        }
        try {
            $this->services->bindAgency($agencyId,$uid);
            return app('json')->success('您已成功绑定代理'.$agency['name']);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }

    }

    /**
     * @OA\Get(
     *     tags={"代理-消费者"},
     *     path="/api/agency/consumer/list",
     *     description="代理绑定消费者列表",
     *     summary="代理绑定消费者列表",
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="integer"), required=false, description="代理UID"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $uid = $request->get('uid');
        if($uid){
            $service = app()->make(AgencyServices::class);
            $where = ['agency_id'=>$service->idByUid($uid)];
        }else{
            $where = [];
        }
        // $where = ['agency_id'=>(int)$request->get('agency_id')];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        try {
            $rst = $this->services->list($where,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"代理-消费者"},
     *     path="/api/agency/consumer/:id/info",
     *     description="代理绑定消费者详情",
     *     summary="代理绑定消费者详情",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="ID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function info(Request $request){
        $id = $request->route('id');
        try {
            $rst = $this->services->info($id);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

}
<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyRecommendServices;
use app\services\agency\AgencyApplicationServices;
use app\services\agency\AgencyServices;
use app\services\user\UserServices;
use app\validate\api\agency\RecommendValidate;
use think\exception\ValidateException;

class AgencyRecommendController{
    protected $services;

    public function __construct(AgencyRecommendServices $services)
    {
        $this->services = $services;
    }

    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/api/agency/recommend/apply",
     *      description="被推荐人提交推荐申请",
     *      summary="被推荐人提交推荐申请",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"uid","recommend_id","name","level","province","city","phone"},
     *                  @OA\Property(property="uid",type="integer",description="申请人ID"),
     *                  @OA\Property(property="recommend_id",type="integer",description="推荐人ID"),
     *                  @OA\Property(property="name",type="string",description="代理名称"),
     *                  @OA\Property(property="level",type="integer",description="1,2,3"),
     *                  @OA\Property(property="province",type="string",description="省ID"),
     *                  @OA\Property(property="city",type="string",description="市ID"),
     *                  @OA\Property(property="phone",type="string",description="电话"),
     *                  @OA\Property(property="address_name",type="string",description="收货人"),
     *                  @OA\Property(property="address_phone",type="string",description="收货电话"),
     *                  @OA\Property(property="address_province",type="string",description="收货地址，省，汉字"),
     *                  @OA\Property(property="address_city",type="string",description="收货地址，市，汉字"),
     *                  @OA\Property(property="address_district",type="string",description="收货地址，区，汉字"),
     *                  @OA\Property(property="address_street",type="string",description="收货地址，街道，汉字"),
     *                  @OA\Property(property="address_detail",type="string",description="收货地址，详细地址，汉字"),
     *                  @OA\Property(property="longitude",type="string",description="经度"),
     *                  @OA\Property(property="latitude",type="string",description="维度"),
     *                  @OA\Property(property="address_city_id",type="string",description="收货地址，市ID"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function apply(Request $request){
	$data = [
	    'uid'=>(int)$request->uid(),
            'recommend_id'=>(int)$request->post('recommend_id'),
            'name'=>$request->post('name'),
            'level'=>$request->post('level'),
            'province'=>$request->post('province',''),
            'city'=>$request->post('city',''),
            'phone'=>$request->post('phone',''),
            'apply_type'=>2,
            'address_province'=>$request->post('address_province',''),
            'address_city'=>$request->post('address_city',''),
            'address_district'=>$request->post('address_district',''),
            'address_street'=>$request->post('address_street',''),
            'address_detail'=>$request->post('address_detail',''),
            'longitude'=>$request->post('longitude',''),
            'latitude'=>$request->post('latitude',''),
            'address_city_id'=>(int)$request->post('address_city_id',''),
            'address_name'=>$request->post('address_name',''),
	    'address_phone'=>$request->post('address_phone',''),
        ];
        //检查是否已经是代理
        $agencyService = app()->make(AgencyServices::class);
        $isAgency = $agencyService->infoByUid($data['uid']);
        if($isAgency){
            return app('json')->fail('已经是代理，不可重复申请');
	}
	//检查是否有还没有待审核的
        $application = app()->make(AgencyApplicationServices::class);
        $hasPending = $application->pendingAppllication($data['uid']);
        if($hasPending){
            return app('json')->fail('有未审核的申请，请等待审核结果');
        }
        // 检查是否有默认地址
        $userService = app()->make(UserServices::class);
        $hasAddress = $userService->getDefaultAddress($data['uid']);
        if(!$hasAddress && $data['address_detail'] == ''){
            return app('json')->fail('请填写默认收货地址');
        }elseif(!$hasAddress && $data['address_detail'] != ''){
            //增加默认收货地址
            $address = [
                'uid'=>$data['uid'],
                'real_name'=>$data['address_name'],
                'phone'=>$data['address_phone'],
                'province'=>$data['address_province'],
                'city'=>$data['address_city'],
                'street'=>$data['address_street'],
                'district'=>$data['address_district'],
                'city_id'=>$data['address_city_id'],
                'detail'=>$data['address_detail'],
                'longitude'=>$data['longitude'],
                'latitude'=>$data['latitude'],
                'is_default'=>1

            ];
            $userService->setDefaultAddress($address);
        }
        $info = $userService->getUserInfo($data['uid'],'real_name,phone,account');
        if($info['real_name'] == '' || $info['phone'] == ''){
            //如果用户没有填写电话和姓名，修改基本信息
            $userService = app()->make(UserServices::class);
            $userService->updateBasicInfo($data['uid'],['real_name'=>$data['name'],'phone'=>$data['phone']]);
        }
        try {
            validate(RecommendValidate::class)->check($data);
        } catch (ValidateException $e) {
            return app('json')->fail($e->getError());
        }
        $service = app()->make(AgencyApplicationServices::class);
        try {
            $service->add($data);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }

    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/recommend/list",
     *     description="推荐申请列表",
     *     summary="推荐申请列表",
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="integer"), required=false, description="0:待审核1:已通过2:驳回"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $status = $request->get('status');
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $service = app()->make(AgencyApplicationServices::class);
        $data = $service->applicationList(['apply_type'=>2,'status'=>$status,'apply_type'=>2],$page,$limit);
        return app('json')->success('ok',$data);
    }

    
    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/api/agency/recommend/approve",
     *      description="财务审核推荐",
     *      summary="财务审核推荐",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"status","id"},
     *                  @OA\Property(property="status",type="integer",description="1:已通过2:驳回"),
     *                  @OA\Property(property="id",type="integer",description="申请的ID"),
     *                  @OA\Property(property="reject_reason",type="string",description="驳回理由"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function approve(Request $request){
        $id = (int)$request->post('id',0);
        $status = (int)$request->post('status',0);
        $rejectReason = $request->post('reject_reason','');
        if(!$id || !$status){
            return app('json')->fail('缺少参数');
        }
        if($status == 2 && $rejectReason == ''){
            return app('json')->fail('需要填写驳回理由');
        }
        $service = app()->make(AgencyApplicationServices::class);
        try {
            $service->approve($id,['status'=>$status,'reject_reason'=>$rejectReason]);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    
    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/recommend/my",
     *     description="我的推荐",
     *     summary="我的推荐",
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="integer"), required=true, description="推荐人的UID"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function myRecommend(Request $request){
        $recommendUid = $request->get('uid');
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        if(!$recommendUid){
            return app('json')->fail('缺少参数');
        }
        $service = app()->make(AgencyApplicationServices::class);
        try {
            $data = $service->myRecommend($recommendUid,$page,$limit);
            return app('json')->success('ok',$data);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

}

<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyApplicationServices;
use app\services\user\UserServices;
use app\services\agency\AgencyServices;
use app\model\user\User;
use app\model\agency\AgencyLevel;
use app\validate\api\agency\InvestValidate;
use think\exception\ValidateException;

class AgencyApplicationController{
    protected $services;

    public function __construct(AgencyApplicationServices $services)
    {
        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/application/list",
     *     description="代理申请列表",
     *     summary="代理申请列表",
     *     @OA\Parameter(name="name", in="query", @OA\Schema(type="string"), required=false, description="申请名称模糊查询"),
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="string"), required=false, description="UID"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $where = [
            'name'=>trim($request->get('name','')),
            'uid'=>(int)$request->get('uid')
        ];
        $rst = $this->services->applicationList($where,$page,$limit);
        return app('json')->success('ok',$rst);
    }

    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/api/agency/application/approve",
     *      description="审核申请",
     *      summary="审核申请",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"id","approval"},
     *                  @OA\Property(property="id",type="integer",description="申请ID"),
     *                  @OA\Property(property="approval",type="integer",description="1:通过 2:驳回"),
     *                  @OA\Property(property="reject_reason",type="string",description="驳回理由"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function approve(Request $request){
        $id = $request->post('id');
        $data = [
            'status'=>(int)$request->post('approval'),
            'reject_reason'=>trim($request->post('reject_reason',''))
        ];
        if(!$id){
            return app('json')->fail('参数错误');
        }
        try {
            $this->services->approve($id,$data);
            //如果是首次投资，还需要准备首次投资的配货
            $detail = $this->services->detail($id);
            if($data['status'] == 1 && $detail['type'] == 1){
                $agencyService = app()->make(AgencyServices::class);
                $rst = $agencyService->findFirstInvestmentGoods($detail);
                return app('json')->success('ok',$rst);
            }else{
                return app('json')->success('ok');
            }
            // return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/application/:id/info",
     *     description="代理申请详情",
     *     summary="代理申请详情",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="申请ID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function detail(Request $request){
        $id = $request->route('id');
        if(!$id){
            return app('json')->fail('缺少参数');
        }
        try {
            $info = $this->services->detail($id);
            return app('json')->success('ok',['info'=>$info]);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/api/agency/application/invest",
     *      description="通过首次投资成为代理",
     *      summary="通过首次投资成为代理",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"name","level","phone","remit_from"},
     *                  @OA\Property(property="name",type="string",description="代理名称"),
     *                  @OA\Property(property="level",type="integer",description="代理等级"),
     *                  @OA\Property(property="remit_from",type="string",description="汇款人"),
     *                  @OA\Property(property="remit_amount",type="decimal",description="汇款金额"),
     *                  @OA\Property(property="initiator",type="integer",description="是否发起人"),
     *                  @OA\Property(property="uid",type="integer",description="UID"),
     *                  @OA\Property(property="province",type="string",description="省ID"),
     *                  @OA\Property(property="city",type="string",description="市ID"),
     *                  @OA\Property(property="phone",type="string",description="联系电话"),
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
     *                  @OA\Property(property="licence",type="string",description="营业执照"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function investToAgency(Request $request){
        $data = [
            'name'=>$request->post('name'),
            'level'=>$request->post('level'),
	    'remit_from'=>$request->post('remit_from'),
	    'remit_amount'=>$request->post('remit_amount','0'),
            'initiator'=>$request->post('initiator',0),
            'uid'=>(int)$request->uid(),
            'province'=>$request->post('province','0'),
            'city'=>$request->post('city','0'),
            'phone'=>$request->post('phone'),
            'status'=>0,
            'recommend_id'=>(int)$request->post('recommend_id',0),
            'address_province'=>$request->post('address_province',''),
            'address_city'=>$request->post('address_city',''),
            'address_district'=>$request->post('address_district',''),
            'address_street'=>$request->post('address_street',''),
            'address_detail'=>$request->post('address_detail',''),
            'longitude'=>$request->post('longitude',''),
            'latitude'=>$request->post('latitude',''),
            'address_city_id'=>$request->post('address_city_id',''),
            'address_name'=>$request->post('address_name',''),
            'address_phone'=>$request->post('address_phone',''),
            'licence'=>$request->post('licence',''),
	];
	if($data['recommend_id'] > 0){
            $data['apply_type'] = 2;
        }
        try {
            validate(InvestValidate::class)->check($data);
        } catch (ValidateException $e) {
            return app('json')->fail($e->getError());
        }
        //检查是否有还没有待审核的
        $hasPending = $this->services->pendingAppllication($data['uid']);
        if($hasPending){
            return app('json')->fail('有未审核的申请，请等待审核结果');
        }
        //检查是否已经是代理
        $agencyService = app()->make(AgencyServices::class);
        $isAgency = $agencyService->infoByUid($data['uid']);
        if($isAgency){
            return app('json')->fail('已经是代理，不可重复申请');
        }
        // 检查发起人
        $check = $this->services->checkInitiator($data['level'],$data['initiator']);
        if($check){
            return app('json')->fail('该地区同级别已有发起人');
	}
	//检查打款金额是不是小于最低金额
        $minimalAmount = AgencyLevel::where('id',(int)$data['level'])->value('money');
        if($minimalAmount){
            $minimalAmount = intval($minimalAmount);
            if(floatval($data['remit_amount']) < $minimalAmount){
                return app('json')->fail('转账金额应大于规定的最小金额');
            }
        }else{
            return app('json')->fail('信息有误，请检查后重新提交');
        }
        $userService = app()->make(UserServices::class);
        // 检查是否有默认地址
        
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
            // $userService->updateInfo($data['uid'],['real_name'=>$data['name'],'phone'=>$data['phone'],'money_status'=>0,'money'=>0]);
            $user = User::where('uid',$data['uid'])->find();
            $user->save(['real_name'=>$data['name'],'phone'=>$data['phone']]);
        }
        try {
            $this->services->add($data);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }


    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/application/status",
     *     description="获取代理申请状态",
     *     summary="获取代理申请状态",
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function currentStatus(Request $request){
        $uid = (int)$request->uid();
        try {
            $rst = $this->services->currentStatus($uid);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }
}

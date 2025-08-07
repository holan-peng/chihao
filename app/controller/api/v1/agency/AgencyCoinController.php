<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyCoinServices;
use app\services\user\UserServices;

class AgencyCoinController{
    protected $services;

    public function __construct(AgencyCoinServices $services)
    {
        $this->services = $services;
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/api/agency/coin/list",
     *     description="代理金币列表",
     *     summary="代理金币列表",
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="integer"), required=false, description="UID"),
     *     @OA\Parameter(name="flow", in="query", @OA\Schema(type="string"), required=false, description="IN:入账 OUT:出账"),
     *     @OA\Parameter(name="trade_type", in="query", @OA\Schema(type="integer"), required=false, description="0:首次投资 1:充值入账 2:购买出账 3:退款冲正 4:积分兑换"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $where = [
            'uid'=>$request->get('uid',0),
            'trade_type'=>$request->get('trade_type'),
            'flow'=>$request->get('flow','')
        ];
        try {
            $data = $this->services->list($where,$page,$limit);
            return app('json')->success('ok',$data);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
        
    }

    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/api/agency/coin/add",
     *      description="金币充值",
     *      summary="金币充值",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"agency_id","amount"},
     *                  @OA\Property(property="agency_id",type="integer",description="代理ID"),
     *                  @OA\Property(property="amount",type="string",description="金额"),
     *                  @OA\Property(property="remarks",type="string",description="备注"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function add(Request $request){
        $uid = (int)$request->uid();
        $userService = app()->make(UserServices::class);
        $userInfo = $userService->getUserInfo($uid,'group_id');
        if($userInfo['group_id'] != 1){
            return app('json')->fail('当前用户不是财务角色');
        }
        $data = [
            'agency_id'=>$request->post('agency_id'),
            'amount'=>$request->post('amount'),
            'remarks'=>$request->post('remarks',''),
        ];
        if(!$data['agency_id'] || !$data['amount']){
            return app('json')->fail('请填写数额');
        }
        $data['amount'] = round(floatval($data['amount']),2);
        if($data['amount'] <= 0){
            return app('json')->fail('请正确的数额');
        }
        try {
            $data = $this->services->add($data);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

}
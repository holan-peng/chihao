<?php

namespace app\controller\api\v1\agency;

use app\Request;
use app\services\agency\AgencyScoreServices;
use app\services\agency\AgencyScoreWithdrawServices;
use app\services\agency\AgencyServices;
use app\services\agency\AgencyWithdrawInfoServices;
use app\services\user\UserServices;
use app\validate\api\agency\ScoreWithdraw;
use think\exception\ValidateException;

class AgencyScoreController{
    protected $services;

    public function __construct(AgencyScoreServices $services)
    {
        $this->services = $services;
    }


    /**
     * @OA\Post(
     *      tags={"积分"},
     *      path="/api/agency/score/to_coin",
     *      description="积分转金币",
     *      summary="积分转金币",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"score"},
     *                  @OA\Property(property="score",type="string",description="积分额"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function toCoin(Request $request){
        $uid = (int)$request->uid();
        $score = floatval($request->post('score'));
        if(!$uid || !$score){
            return app('json')->fail('缺少参数');
        }
        $check = $this->services->checkSufficient($uid,$score);
        if(!$check){
            return app('json')->fail('积分不足');
        }
        if(floatval($score) <= 0){
            return app('json')->fail('金额必须大于零');
        }
        try {
            $this->services->toCoin($uid,$score);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Post(
     *      tags={"积分"},
     *      path="/api/agency/score/withdraw",
     *      description="积分提现",
     *      summary="积分提现",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"score","invoice","account","licence","bank_name"},
     *                  @OA\Property(property="score",type="string",description="积分额"),
     *                  @OA\Property(property="invoice",type="string",description="发票附件地址"),
     *                  @OA\Property(property="account",type="string",description="收款账户"),
     *                  @OA\Property(property="bank",type="string",description="收款银行"),
     *                  @OA\Property(property="bank_name",type="string",description="详细支行"),
     *                  @OA\Property(property="licence",type="string",description="营业执照地址"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function withdraw(Request $request){
        $uid = (int)$request->uid();
        $agencyService = app()->make(AgencyServices::class);
        $data = [
            'uid'=>$uid,
            'amount'=>$request->post('score'),
            'invoice'=>$request->post('invoice',''),
            'account'=>$request->post('account'),
            'bank'=>$request->post('bank',''),
            'bank_name'=>$request->post('bank_name'),
            'licence'=>$request->post('licence'),
            'agency_id'=>$agencyService->idByUid($uid)
        ];
        try {
            validate(ScoreWithdraw::class)->check($data);
        } catch (ValidateException $e) {
            return app('json')->fail($e->getError());
        }
        // $userService = app()->make(UserServices::class);
        // $user = $userService->getUserInfo($uid);
        $availableScore = $this->services->availableScore($uid);
        if(floatval($data['amount']) > $availableScore){
            return app('json')->fail('提现额度不能大于总额度');
        }
        if(floatval($data['amount']) <= 0){
            return app('json')->fail('提现必须大于零');
        }
        $service = app()->make(AgencyScoreWithdrawServices::class);
        $pending = $service->pending($uid);
        if($pending){
            return app('json')->fail('有审核中的申请，请等待');
        }
        $agencySerice = app()->make(AgencyServices::class);
        $agencySerice->updateByUid($data['uid'],['bank'=>$data['bank'],'account'=>$data['account'],'licence'=>$data['licence'],'bank_name'=>$data['bank_name']]);
        try {
            $service->add($data);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"积分"},
     *     path="/api/agency/score/withdraw/list",
     *     description="积分提现-提现记录",
     *     summary="积分提现-提现记录",
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="integer"), required=false, description="0:待审核 1:通过 2:未通过"),
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="integer"), required=false, description="UID"),
     *     @OA\Parameter(name="is_paid", in="query", @OA\Schema(type="integer"), required=false, description="0:未打款 1:已打款"),
     *     @OA\Parameter(name="is_finish", in="query", @OA\Schema(type="integer"), required=false, description="1:已完成，或留空"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function withdrawList(Request $request){
        $where = [
            'status'=>$request->get('status'),
            'uid'=>$request->get('uid'),
            'is_paid'=>$request->get('is_paid'),
            'is_finish'=>$request->get('is_finish',0)

        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $service = app()->make(AgencyScoreWithdrawServices::class);
        try {
            $rst = $service->withdrawList($where,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    
    /**
     * @OA\Post(
     *      tags={"积分"},
     *      path="/api/agency/score/withdraw/approve",
     *      description="积分提现-审核",
     *      summary="积分提现-审核",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"id","status"},
     *                  @OA\Property(property="id",type="integer",description="ID"),
     *                  @OA\Property(property="status",type="integer",description="1:通过 2:未通过"),
     *                  @OA\Property(property="reject_reason",type="string",description="驳回理由"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function withdrawApprove(Request $request){
        $id = (int)$request->post('id');
        $status = (int)$request->post('status',0);
        $reject_reason = $request->post('reject_reason','');
        $service = app()->make(AgencyScoreWithdrawServices::class);
        $withdrawInfo = $service->info($id);
        $amount = floatval($withdrawInfo->amount);
        $availableScore = $this->services->availableScore($withdrawInfo->uid);
        if($amount > $availableScore){
            return app('json')->fail('体现额度已大于当前可用额度');
        }
        if(!$id || !$status){
            return app('json')->fail('缺少参数');
        }
        if($status == 2 && $reject_reason==''){
            return app('json')->fail('驳回理由不能为空');
        }
        try {
            $service->approve($id,$status,$reject_reason);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Post(
     *      tags={"积分"},
     *      path="/api/agency/score/withdraw/pay",
     *      description="积分提现-支付",
     *      summary="积分提现-支付",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"id","paid_time"},
     *                  @OA\Property(property="id",type="integer",description="ID"),
     *                  @OA\Property(property="paid_time",type="string",description="支付时间"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function withdrawPay(Request $request){
        $id = (int)$request->post('id');
        $paidTime = $request->post('paid_time','');
        if(!$id || $paidTime == ''){
            return app('json')->fail('缺少参数');
        }
        $service = app()->make(AgencyScoreWithdrawServices::class);
        $info = $service->withdrawInfo($id);
        if($info['status'] != 1){
            return app('json')->fail('当前提现未通过审核');
        }
        try {
            $service->pay($id,$paidTime);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    /**
     * @OA\Get(
     *     tags={"积分"},
     *     path="/api/agency/score/scoreList",
     *     description="积分列表",
     *     summary="积分列表",
     *     @OA\Parameter(name="uid", in="query", @OA\Schema(type="integer"), required=false, description="UID"),
     *     @OA\Parameter(name="flow", in="query", @OA\Schema(type="string"), required=false, description="IN:入账 OUT:出账"),
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="integer"), required=false, description="1:销售 2:推荐奖励 3:转换为金币 4:提现"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function scoreList(Request $request){
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $where = [
            'uid'=>$request->get('uid',0),
            'type'=>$request->get('type',0),
            'flow'=>$request->get('flow',''),
        ];
        try {
            $rst = $this->services->list($where,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }



    public function withdrawInfo(Request $request){
        $uid = (int)$request->uid();
        $service = app()->make(AgencyWithdrawInfoServices::class);
        $rst = $service->info($uid);
        return app('json')->success('ok',$rst);
    }

}
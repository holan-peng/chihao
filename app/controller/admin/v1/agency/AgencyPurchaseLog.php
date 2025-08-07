<?php

namespace app\controller\admin\v1\agency;
use app\controller\admin\AuthController;
use app\Request;
use think\facade\App;
use app\services\agency\AgencyPurchaseLogServices;

class AgencyPurchaseLog extends AuthController{
    protected $services;
    public function __construct(App $app, AgencyPurchaseLogServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/purchaselog/list",
     *     description="交易记录",
     *     summary="交易记录",
     *     @OA\Parameter(name="level", in="query", @OA\Schema(type="integer"), required=false, description="代理等级"),
     *     @OA\Parameter(name="maganer_level", in="query", @OA\Schema(type="integer"), required=false, description="管理等级"),
     *     @OA\Parameter(name="from_date", in="query", @OA\Schema(type="integer"), required=false, description="开始时间"),
     *     @OA\Parameter(name="to_date", in="query", @OA\Schema(type="integer"), required=false, description="结束时间"),
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="integer"), required=false, description="1:购买 2:退还"),
     *     @OA\Parameter(name="order_id", in="query", @OA\Schema(type="string"), required=false, description="订单ID-WX开头"),
     *     @OA\Parameter(name="share_uid", in="query", @OA\Schema(type="int"), required=false, description="分润人的UID"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $where = [
            'level'=>$request->get('level'),
            'maganer_level'=>$request->get('maganer_level'),
            'from_date'=>$request->get('from_date'),
            'to_date'=>$request->get('to_date'),
            'type'=>$request->get('type'),
            'order_id'=>$request->get('order_id'),
            'share_uid'=>$request->get('share_uid'),
        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        try {
            $rst = $this->services->list($where,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }
}
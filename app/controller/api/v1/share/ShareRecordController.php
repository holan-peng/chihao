<?php

namespace app\controller\api\v1\share;

use app\Request;
use app\services\share\ShareRecordServices;

class ShareRecordController{
    protected $services;

    public function __construct(ShareRecordServices $services)
    {
        $this->services = $services;
    }


    /**
     * @OA\Get(
     *     tags={"分润"},
     *     path="/api/share/record/list",
     *     description="全部分润记录",
     *     summary="全部分润记录",
     *     @OA\Parameter(name="withdraw", in="query", @OA\Schema(type="integer"), required=false, description="0:未提现1:已提现"),
     *     @OA\Parameter(name="level", in="query", @OA\Schema(type="integer"), required=false, description="参与分润的用户代理等级"),
     *     @OA\Parameter(name="order_id", in="query", @OA\Schema(type="string"), required=false, description="购买订单模糊查询"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $where = [
            'withdraw'=>$request->get('withdraw'),
            'level'=>$request->get('level'),
            'page'=>$request->get('page',1),
            'limit'=>$request->get('limit',10),
            'order_id'=>trim($request->get('order_id')),
        ];
        try {
            $rst = $this->services->list($where,$where['page'],$where['limit']);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    /**
     * @OA\Get(
     *     tags={"分润"},
     *     path="/api/share/record/personal",
     *     description="个人分润记录",
     *     summary="个人分润记录",
     *     @OA\Parameter(name="withdraw", in="query", @OA\Schema(type="integer"), required=false, description="0:未提现1:已提现"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function personalList(Request $request){
        $uid = $request->uid();
        if(!$uid){
            return app('json')->fail('请登录后查看');
        }
        $where = [
            'withdraw'=>$request->get('withdraw')
        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        try {
            $rst = $this->services->personalList($where,$uid,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    
}
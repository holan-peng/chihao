<?php

namespace app\controller\admin\v1\agency;
use app\controller\admin\AuthController;
use think\facade\App;
use app\Request;
use app\services\agency\AgencyScoreServices;

class AgencyScore extends AuthController{
    protected $services;
    public function __construct(App $app, AgencyScoreServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/score/log",
     *     description="积分记录",
     *     summary="积分记录",
     *     @OA\Parameter(name="agency_id", in="query", @OA\Schema(type="integer"), required=false, description="代理ID"),
     *     @OA\Parameter(name="date_from", in="query", @OA\Schema(type="string"), required=false, description="起始时间"),
     *     @OA\Parameter(name="date_to", in="query", @OA\Schema(type="string"), required=false, description="结束时间"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页容"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function log(Request $request){
        $where = [
            'agency_id'=>$request->get('agency_id',0),
            'date_from'=>$request->get('date_from',null),
            'date_to'=>$request->get('date_to',null),
        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        // if(!$where['agency_id']){
        //     return app('json')->fail('缺少参数');
        // }
        if($where['date_from']){
            $where['date_from'] = strtotime($where['date_from']);
        }
        if($where['date_to']){
            $where['date_to'] = strtotime($where['date_to']);
        }
        try {
            $log = $this->services->log($where,$page,$limit);
            return app('json')->success('ok',$log);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

}

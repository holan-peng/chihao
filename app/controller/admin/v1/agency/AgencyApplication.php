<?php

namespace app\controller\admin\v1\agency;
use app\controller\admin\AuthController;
use app\services\agency\AgencyApplicationServices;
use think\facade\App;
use app\Request;

class AgencyApplication extends AuthController{
    protected $services;
    public function __construct(App $app, AgencyApplicationServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/application/list",
     *     description="代理申请列表，管理后台",
     *     summary="代理申请列表，管理后台",
     *     @OA\Parameter(name="name", in="query", @OA\Schema(type="string"), required=false, description="申请名称模糊查询"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $where = [
            'name'=>trim($request->get('name',''))
        ];
        $rst = $this->services->applicationList($where,$page,$limit);
        return app('json')->success('ok',$rst);
    }


    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/adminapi/agency/application/approve",
     *      description="审核申请，管理后台",
     *      summary="审核申请，管理后台",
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
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail('操作失败');
        }
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/application/:id/info",
     *     description="代理申请详情，管理后台",
     *     summary="代理申请详情，管理后台",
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
            return app('json')->fail('操作失败');
        }
    }
}
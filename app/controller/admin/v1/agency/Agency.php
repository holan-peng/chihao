<?php

namespace app\controller\admin\v1\agency;
use app\controller\admin\AuthController;
use think\facade\App;
use app\Request;
use app\services\agency\AgencyServices;
use think\exception\ValidateException;
use app\validate\admin\agency\AgencyValidate;
use app\validate\admin\agency\ManagerUpdateValidate;


/**
 * @OA\Info(title="吃号代理", version="1.0")
 */

class Agency extends AuthController{
    protected $services;
    public function __construct(App $app, AgencyServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/list",
     *     description="代理列表",
     *     summary="代理列表",
     *     @OA\Parameter(name="level", in="query", @OA\Schema(type="integer"), required=false, description="1:分公司2:子公司3:合伙人"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="分页"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页容量"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function list(Request $request){
        $where = [
            'level'=>$request->get('level',0)
        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);
        $data = $this->services->getList($where,$page,$limit);
        return app('json')->success('ok',$data);
    }

    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/:id/info",
     *     description="代理详情",
     *     summary="代理详情",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="ID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function info(Request $request){
        $id = $request->route('id');
        if(!$id){
            return app('json')->fail('缺少参数');
        }
        $info = $this->services->info($id);
        return app('json')->success('ok',['info'=>$info]);
    }

    /**
     * @OA\Post(
     *      tags={"代理"},
     *      path="/adminapi/agency/update",
     *      description="更新或新增代理",
     *      summary="更新或新增代理",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"name","level","initiator","status","uid","parent_id","province","city","phone"},
     *                  @OA\Property(property="name",type="string",description="代理名称"),
     *                  @OA\Property(property="level",type="integer",description="代理等级"),
     *                  @OA\Property(property="initiator",type="integer",description="是否发起人"),
     *                  @OA\Property(property="status",type="integer",description="1:正常0:禁用"),
     *                  @OA\Property(property="uid",type="integer",description="UID"),
     *                  @OA\Property(property="parent_id",type="integer",description="父ID"),
     *                  @OA\Property(property="province",type="string",description="省ID"),
     *                  @OA\Property(property="city",type="string",description="市ID"),
     *                  @OA\Property(property="phone",type="string",description="联系电话"),
     *                  @OA\Property(property="id",type="integer",description="ID"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function update(Request $request){
        $param = [
            'name'=>$request->post('name'),
            'level'=>$request->post('level'),
            'initiator'=>$request->post('initiator'),
            'status'=>$request->post('status'),
            'uid'=>$request->post('uid'),
            'parent_id'=>$request->post('parent_id'),
            'city'=>$request->post('city'),
            'province'=>$request->post('province'),
            'phone'=>$request->post('phone'),
            'id'=>$request->post('id'),
        ];
        try {
            validate(AgencyValidate::class)->check($param);
        } catch (ValidateException  $e) {
            return app('json')->fail($e->getError());
        }
        try {
            $this->services->update($param);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }


    /**
     * @OA\Get(
     *     tags={"代理"},
     *     path="/adminapi/agency/:id/subs",
     *     description="下级代理",
     *     summary="下级代理",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="ID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function subs(Request $request){
        $id = $request->route('id');
        if(!$id){
            return app('json')->fail('缺少参数');
        }
        $list = $this->services->subs($id);
        return app('json')->success('ok',['list'=>$list]);
    }


    /**
     * @OA\Get(
     *     tags={"管理层"},
     *     path="/adminapi/agency/manager/list",
     *     description="管理层列表",
     *     summary="管理层列表",
     *     @OA\Parameter(name="manager_level", in="query", @OA\Schema(type="integer"), required=false, description="1:副总 2:总监"),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer"), required=false, description="页码"),
     *     @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer"), required=false, description="页数"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function managerList(Request $request){
        $where = [
            'manager_level'=>$request->get('manager_level',0)
        ];
        $page = $request->get('page',1);
        $limit = $request->get('limit',10);

        try {
            $rst = $this->services->managerList($where,$page,$limit);
            return app('json')->success('ok',$rst);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }

    }

    /**
     * @OA\Post(
     *      tags={"管理层"},
     *      path="/adminapi/agency/manager/update",
     *      description="更新或新增管理层",
     *      summary="更新或新增管理层",
     *      @OA\RequestBody(
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  required={"name","uid","manager_level","phone"},
     *                  @OA\Property(property="name",type="string",description="名称"),
     *                  @OA\Property(property="uid",type="integer",description="UID"),
     *                  @OA\Property(property="manager_level",type="integer",description="1:副总经理 2:总监"),
     *                  @OA\Property(property="phone",type="integer",description="联系电话"),
     *                  @OA\Property(property="parent_id",type="integer",description="上级ID"),
     *                  @OA\Property(property="level",type="integer",description="1:庄主  0或null代表不是庄主"),
     *                  @OA\Property(property="province",type="string",description="省ID"),
     *                  @OA\Property(property="id",type="integer",description="ID  有ID则更新"),
     *              )
     *          )
     *      ),
     *      @OA\Response(response="200", description="successful")
     * )
     */
    public function managerUpdate(Request $request){
        $data = [
            'name'=>trim($request->post('name')),
            'uid'=>$request->post('uid'),
            'manager_level'=>$request->post('manager_level'),
            'phone'=>trim($request->post('phone')),
            'province'=>$request->post('province','0'),
            'id'=>$request->post('id'),
            'parent_id'=>$request->post('parent_id',0),
            'level'=>$request->post('level',0),
        ];
        
        try {
            validate(ManagerUpdateValidate::class)->check($data);
        } catch (ValidateException  $e) {
            return app('json')->fail($e->getError());
        }
        if($data['manager_level'] == 2 && $data['parent_id'] == 0){
            return app('json')->fail('请选择上级副总');
        }
        try {
            $this->services->managerUpdate($data);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

}

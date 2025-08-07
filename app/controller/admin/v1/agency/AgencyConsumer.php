<?php

namespace app\controller\admin\v1\agency;
use app\controller\admin\AuthController;
use app\services\agency\AgencyConsumerServices;
use app\services\agency\AgencyServices;
use think\facade\App;
use app\Request;


class AgencyConsumer extends AuthController{
    protected $services;
    public function __construct(App $app, AgencyConsumerServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"代理-消费者"},
     *     path="/adminapi/agency/:id/generate/consumerUrl",
     *     description="生成绑定消费者二维码",
     *     summary="生成绑定消费者二维码",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="代理ID"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function generateConsumerUrl(Request $request){
        $id = $request->route('id');
        if(!$id){
            return app('json')->fail('参数有误');
        }
        $service = app()->make(AgencyServices::class);
        $info = $service->info($id);
        $uid = $info['uid'];
        $url = $service->generateConsumerUrl($uid);
        try {
            $service->updateByUid($uid,['consumer_url'=>$url]);
            return app('json')->success('ok');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }

    }


}
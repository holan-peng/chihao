<?php

namespace app\controller\api\v1\finance;

use app\Request;
use app\services\finance\FinanceServices;


class FinanceController
{
    protected $services;

    public function __construct(FinanceServices $services)
    {
        $this->services = $services;
    }
    /**
     * @OA\Get(
     *     tags={"财务端小程序"},
     *     path="/api/finance/distribution/product/:id",
     *     description="获取配货产品信息",
     *     summary="获取配货产品信息",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="配货申请 id"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function product(Request $request)
    {
        $id = $request->route('id');
        if (!$id) {
            return app('json')->fail('缺少参数');
        }
        try {
            $info = $this->services->getProduct($id);
            return app('json')->success('ok', $info);
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     tags={"财务端小程序"},
     *     path="/api/finance/distribution/confirm/:id",
     *     description="确认配货",
     *     summary="确认配货",
     *     @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), required=true, description="配货申请 id"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function confirm(Request $request)
    {
        $id = $request->route('id');
        if (!$id) {
            return app('json')->fail('缺少参数');
        }
        try {
            $info = $this->services->confirm($id);
            return app('json')->success('配货完成！');
        } catch (\Throwable $th) {
            return app('json')->fail($th->getMessage());
        }
    }



}

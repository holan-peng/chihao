<?php

namespace app\controller\erp;

use app\jobs\product\ProductSyncErp;
use app\Request;
use think\Response;
use \think\facade\Log;

class StockController
{
    /**
     * 库存回调
     * @param Request $request
     * @return void
     */
    public function stockCallback(Request $request)
    {
        [$datas] = $request->postMore([
            ['datas', []]
        ], true);

        Log::info(['data' => json_encode($datas), 'type' => 'stockCallback']);
        if (sys_config('erp_open')) {
            ProductSyncErp::dispatchDo('updatePlatformStock', [$datas]);
        }

        return Response::create(['code' => "0", "msg" => "执行成功"], "json");
    }
}
<?php

namespace app\controller\store\export;


use app\controller\store\AuthController;
use app\services\other\export\ExportServices;
use app\services\store\finance\StoreFinanceFlowServices;
use think\facade\App;

/**
 * 导出excel类
 * Class ExportExcel
 * @package app\controller\store\export
 */
class ExportExcel extends AuthController
{
    /**
     * @var ExportServices
     */
    protected $service;

    /**
     * ExportExcel constructor.
     * @param App $app
     * @param ExportServices $services
     */
    public function __construct(App $app, ExportServices $services)
    {
        parent::__construct($app);
        $this->service = $services;
    }

    /**
     * 门店账单下载
     * @param StoreFinanceFlowServices $services
     * @return mixed
     */
    public function financeRecord(StoreFinanceFlowServices $services)
    {
        [$ids] = $this->request->getMore([
            ['ids', '']
        ], true);
        $where['id'] = $ids ? explode(',', $ids) : [];
        $where['is_del'] = 0;
        $where['store_id'] = $this->storeId;
        $where['no_type'] = 1;
        $data = $services->getList($where);
        return $this->success($this->service->financeRecord($data['list'] ?? []));
    }

}

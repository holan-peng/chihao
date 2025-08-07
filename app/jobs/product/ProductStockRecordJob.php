<?php


namespace app\jobs\product;


use app\services\product\product\StoreProductStockRecordServices;
use crmeb\basic\BaseJobs;
use crmeb\traits\QueueTrait;
use think\facade\Log;

/**
 * 库存记录
 * Class ProductStockRecordJob
 * @package app\jobs\product
 */
class ProductStockRecordJob extends BaseJobs
{
    use QueueTrait;

    public function doJob(int $id, array $valueGroup)
    {
        try {
            /** @var StoreProductStockRecordServices $storeProductStockRecordServices */
            $storeProductStockRecordServices = app()->make(StoreProductStockRecordServices::class);
            //保存库存记录
            $storeProductStockRecordServices->saveRecord($id, $valueGroup);
        } catch (\Throwable $e) {
            Log::error('写入商品库存记录发生错误,错误原因:' . $e->getMessage());
        }
        return true;
    }
}

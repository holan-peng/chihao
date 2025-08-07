<?php


namespace app\dao\product\product;


use app\dao\BaseDao;
use app\model\product\product\StoreProductStockRecord;

/**
 * 库存记录
 * Class StoreProductStockRecordDao
 * @package app\dao\product\product
 */
class StoreProductStockRecordDao extends BaseDao
{
    /**
     * 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return StoreProductStockRecord::class;
    }

    
}

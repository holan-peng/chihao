<?php


namespace app\dao\store\product;

use app\dao\BaseDao;
use app\model\store\product\ProductAttrValue;

/**
 * 配送dao
 * Class DeliveryServiceDao
 * @package app\dao\store
 */
class ProductAttrValueDao extends BaseDao
{
    /**
     * 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return ProductAttrValue::class;
    }
}

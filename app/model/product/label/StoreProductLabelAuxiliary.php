<?php


namespace app\model\product\label;


use app\model\product\sku\StoreProductAttrValue;
use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * 标签辅助表
 * Class StoreProductLabelAuxiliary
 * @package app\model\product\label
 */
class StoreProductLabelAuxiliary extends BaseModel
{
    use ModelTrait;

    /**
     * @var string
     */
    protected $key = 'id';

    /**
     * @var string
     */
    protected $name = 'store_product_label_auxiliary';

}

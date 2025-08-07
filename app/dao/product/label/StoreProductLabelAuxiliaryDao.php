<?php


namespace app\dao\product\label;


use app\dao\BaseDao;
use app\model\product\label\StoreProductLabelAuxiliary;

/**
 * Class StoreProductLabelAuxiliaryDao
 * @package app\dao\product\label
 */
class StoreProductLabelAuxiliaryDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return StoreProductLabelAuxiliary::class;
    }
}

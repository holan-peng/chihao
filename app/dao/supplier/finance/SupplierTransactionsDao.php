<?php


namespace app\dao\supplier\finance;


use app\dao\BaseDao;
use app\model\supplier\finance\SupplierTransactions;

/**
 * 门店流水
 * Class StoreExtractDao
 * @package app\dao\store\finance
 */
class SupplierTransactionsDao extends BaseDao
{
    /**
     * 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return SupplierTransactions::class;
    }


}

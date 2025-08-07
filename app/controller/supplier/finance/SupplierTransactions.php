<?php

namespace app\controller\supplier\finance;


use app\services\supplier\finance\SupplierTransactionsServices;
use think\facade\App;
use app\controller\supplier\AuthController;


/**
 * 供应商交易
 * Class SupplierTransactions
 * @package app\controller\supplier\finance
 */
class SupplierTransactions extends AuthController
{
    /**
     * StoreFinanceFlow constructor.
     * @param App $app
     * @param SupplierTransactionsServices $services
     */
    public function __construct(App $app, SupplierTransactionsServices $services)
    {
        parent::__construct($app);
        $this->services = $services;
    }

}

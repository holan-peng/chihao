<?php


namespace app\listener\supplier;


use app\jobs\order\CityDeliveryJob;
use app\jobs\product\ProductSyncStoreJob;
use crmeb\interfaces\ListenerInterface;

/**
 * 供应商创建成功事件
 * Class SupplierSuccess
 * @package app\listener\supplier
 */
class SupplierSuccess implements ListenerInterface
{

    public function handle($event): void
    {

    }


}


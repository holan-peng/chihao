<?php


namespace app\listener\store;


use app\jobs\order\CityDeliveryJob;
use app\jobs\product\ProductSyncStoreJob;
use crmeb\interfaces\ListenerInterface;

/**
 * 门店创建成功事件
 * Class StoreSuccess
 * @package app\listener\store
 */
class StoreSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        //提交数据,门店id
        [$data, $id, $is_new, $product_ids] = $event;
        if ($is_new) {
            ProductSyncStoreJob::dispatchDo('syncProducts', [$id, $product_ids]);
        }

		//修改、保存uu、达达门店
		CityDeliveryJob::dispatchDo('syncCityShop', [$id, $is_new]);
    }
}

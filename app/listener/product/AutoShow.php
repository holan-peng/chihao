<?php

namespace app\listener\product;

use app\services\product\product\StoreProductServices;
use crmeb\utils\Cron;
use crmeb\interfaces\ListenerInterface;
use think\facade\Log;

/**
 * 自动上下架
 * Class Create
 * @package app\listener\order
 */
class AutoShow extends Cron implements ListenerInterface
{
    /**
     * @param $event
     */
    public function handle($event): void
    {
        //自动上下架
        $this->tick(1000 * 60, function () {
            //自动上下架
            try {
                /** @var StoreProductServices $storeProductServices */
                $storeProductServices = app()->make(StoreProductServices::class);
                return $storeProductServices->autoUpperShelves();
            } catch (\Throwable $e) {
                Log::error('自动上下架,失败原因:[' . class_basename($this) . ']' . $e->getMessage());
            }
        });
    }
}

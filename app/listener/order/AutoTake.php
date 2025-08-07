<?php

namespace app\listener\order;

use app\services\order\StoreOrderTakeServices;
use crmeb\utils\Cron;
use crmeb\interfaces\ListenerInterface;
use think\facade\Log;

/**
 * 订单自动确认收货
 * Class AutoTake
 * @package app\listener\order
 */
class AutoTake extends Cron  implements ListenerInterface
{
    /**
     * @param $event
     */
    public function handle($event): void
    {
        //订单自动确认收货
        $this->tick(1000 * 60 * 30, function (){
            //自动收货
            try {
                /** @var StoreOrderTakeServices $services */
                $services = app()->make(StoreOrderTakeServices::class);
                return $services->autoTakeOrder();
            } catch (\Throwable $e) {
                Log::error('自动收货,失败原因:[' . class_basename($this) . ']' . $e->getMessage());
            }
        });

    }
}

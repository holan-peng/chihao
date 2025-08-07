<?php

namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;

/**
 * 订单改价
 * Class PriceRevision
 * @package app\listener\order
 */
class PriceRevision implements ListenerInterface
{
    /**
     * @param $event
     */
    public function handle($event): void
    {
        [$order, $pay_price] = $event;
        //消息推送
        event('notice.notice', [['order' => $order, 'pay_price' => $pay_price], 'price_revision']);


    }
}

<?php

namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;

/**
 * 订单拒绝申请退款事件
 * Class PriceRevision
 * @package app\listener\order
 */
class RefuseRefund implements ListenerInterface
{
    /**
     * @param $event
     */
    public function handle($event): void
    {
        [$orderInfo] = $event;
        //消息推送
        event('notice.notice', [['orderInfo' => $orderInfo], 'send_order_refund_no_status']);



    }
}

<?php


namespace app\listener\pay;


/**
 * 退款异步回调
 * Class RefundedNotifyListener
 * @package app\listener\pay
 */
class RefundedNotifyListener
{

    public function handle($event)
    {
        [$message, $reqInfo] = $event;
    }
}

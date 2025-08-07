<?php


namespace app\listener\pay;

/**
 * 扫码支付异步回调
 * Class ScannedNotifyListener
 * @package app\listener\pay
 */
class ScannedNotifyListener
{

    public function handle($event)
    {
        [$message] = $event;


    }
}

<?php


namespace app\listener\notice\sms;


use crmeb\interfaces\ListenerInterface;

/**
 * 短信发送成功后事件
 * Class SendAfterSuccess
 * @package app\listener\sms
 */
class SendAfterSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$code, $phone] = $event;

    }
}

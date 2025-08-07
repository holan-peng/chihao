<?php


namespace app\listener\store;


use crmeb\interfaces\ListenerInterface;

/**
 * 修改门店状态
 * Class StatusSuccess
 * @package app\listener\store
 */
class StatusSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$id, $isShow] = $event;
    }
}

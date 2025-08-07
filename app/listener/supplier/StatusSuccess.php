<?php


namespace app\listener\supplier;


use crmeb\interfaces\ListenerInterface;

/**
 * 修改供应商状态
 * Class StatusSuccess
 * @package app\listener\supplier
 */
class StatusSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$id, $isShow] = $event;
    }
}

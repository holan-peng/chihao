<?php


namespace app\listener\store;


use crmeb\interfaces\ListenerInterface;

/**
 * 删除门店成功事件
 * Class DeleteSuccess
 * @package app\listener\store
 */
class DeleteSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        //门店id
        [$id] = $event;
    }
}

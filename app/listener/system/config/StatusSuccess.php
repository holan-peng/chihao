<?php


namespace app\listener\system\config;


use crmeb\interfaces\ListenerInterface;

/**
 * 修改状态
 * Class StatusSuccess
 * @package app\listener\config
 */
class StatusSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$id, $isShow] = $event;
        \crmeb\services\SystemConfigService::clear();
    }
}

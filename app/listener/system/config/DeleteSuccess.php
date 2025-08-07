<?php


namespace app\listener\system\config;


use crmeb\interfaces\ListenerInterface;

/**
 * 删除配置成功
 * Class DeleteSuccess
 * @package app\listener\config
 */
class DeleteSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$id] = $event;
        \crmeb\services\SystemConfigService::clear();
    }
}

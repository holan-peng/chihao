<?php


namespace app\listener\system\config;


use crmeb\interfaces\ListenerInterface;

/**
 * 配置创建成功
 * Class CreateSuccess
 * @package app\listener\config
 */
class CreateSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$data] = $event;
        \crmeb\services\SystemConfigService::clear();
    }
}

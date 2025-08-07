<?php


namespace app\listener\system;


use crmeb\interfaces\ListenerInterface;
use crmeb\services\CacheService;

/**
 * diy更新事件
 * Class DiyUpdateSuccess
 * @package app\listener\system
 */
class DiyUpdateSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        CacheService::redisHandler('diy')->clear();
    }
}

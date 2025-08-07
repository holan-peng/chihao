<?php


namespace app\listener\user;


use crmeb\interfaces\ListenerInterface;
use crmeb\services\CacheService;

/**
 * 更新收货地址事件
 * Class AddressUpdateSuccess
 * @package app\listener\user
 */
class AddressUpdateSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        CacheService::redisHandler('userAdder')->clear();
    }
}

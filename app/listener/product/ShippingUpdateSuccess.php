<?php


namespace app\listener\product;


use crmeb\interfaces\ListenerInterface;
use crmeb\services\CacheService;

/**
 * Class ShippingUpdateSuccess
 * @package app\listener\product
 */
class ShippingUpdateSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        CacheService::redisHandler('apiShipping')->clear();
    }
}

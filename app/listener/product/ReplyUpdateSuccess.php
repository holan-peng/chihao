<?php


namespace app\listener\product;


use crmeb\interfaces\ListenerInterface;
use crmeb\services\CacheService;

/**
 * Class ReplyUpdateSuccess
 * @package app\listener\product
 */
class ReplyUpdateSuccess implements ListenerInterface
{

    /**
     * @param $event
     */
    public function handle($event): void
    {
        [$uid] = $event;
        CacheService::redisHandler('relation_' . fmod((float)$uid, (float)10))->clear();
    }
}

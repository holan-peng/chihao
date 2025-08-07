<?php


namespace app\listener\product;


use crmeb\interfaces\ListenerInterface;

/**
 * 修改商品状态
 * Class StatusSuccess
 * @package app\listener\product
 */
class StatusSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        event('get.config');
    }
}

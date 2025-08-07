<?php


namespace app\listener\product;


use app\services\order\StoreCartServices;
use crmeb\interfaces\ListenerInterface;

/**
 * 删除商品成功事件
 * Class DeleteSuccess
 * @package app\listener\product
 */
class DeleteSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        [$id] = $event;
		if (!is_array($id)) {
			$id = [$id];
		}
        /** @var StoreCartServices $cartService */
        $cartService = app()->make(StoreCartServices::class);
        $cartService->changeStatus($id, 0);
        event('get.config');
    }
}

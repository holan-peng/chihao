<?php


namespace app\controller\api\v1\work;

use app\services\kefu\ProductServices;

/**
 * Class ProductController
 * @package app\controller\api\v1\work
 */
class ProductController extends BaseWorkController
{

    /**
     * ProductController constructor.
     * @param ProductServices $services
     */
    public function __construct(ProductServices $services)
    {
        parent::__construct();
        $this->service = $services;
    }

    /**
     * 获取用户购买记录
     * @return mixed
     */
    public function getCartProductList(string $store_name = '')
    {
        $uid = $this->clientInfo['uid'] ?? 0;
        if (!$uid) {
            return $this->success([]);
        }
        return $this->success(get_thumb_water($this->service->getProductCartList((int)$uid, $store_name)));
    }

    /**
     * 用户浏览记录
     * @param string $store_name
     * @return mixed
     */
    public function getVisitProductList(string $store_name = '')
    {
        $uid = $this->clientInfo['uid'] ?? 0;
        if (!$uid) {
            return $this->success([]);
        }
        return $this->success(get_thumb_water($this->service->getVisitProductList((int)$uid, $store_name)));
    }

    /**
     * 获取用户购买的热销商品
     * @param string $store_name
     * @return mixed
     */
    public function getProductHotSale(string $store_name = '')
    {
        $uid = $this->clientInfo['uid'] ?? 0;
        if (!$uid) {
            return $this->success([]);
        }
        return $this->success(get_thumb_water($this->service->getProductHotSale((int)$uid, $store_name)));
    }
}

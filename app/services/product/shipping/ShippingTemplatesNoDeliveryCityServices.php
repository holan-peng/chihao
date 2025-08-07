<?php


namespace app\services\product\shipping;


use app\dao\product\shipping\ShippingTemplatesNoDeliveryCityDao;
use app\services\BaseServices;

/**
 * 不送达和城市数据连表业务处理层
 * Class ShippingTemplatesNoDeliveryCityServices
 * @package app\services\product\shipping
 * @mixin ShippingTemplatesNoDeliveryCityDao
 */
class ShippingTemplatesNoDeliveryCityServices extends BaseServices
{
    /**
     * 构造方法
     * ShippingTemplatesNoDeliveryCityServices constructor.
     * @param ShippingTemplatesNoDeliveryCityDao $dao
     */
    public function __construct(ShippingTemplatesNoDeliveryCityDao $dao)
    {
        $this->dao = $dao;
    }
}

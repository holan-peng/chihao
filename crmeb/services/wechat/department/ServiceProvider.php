<?php


namespace crmeb\services\wechat\department;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

/**
 * Class ServiceProvider
 * @author 等风来
 * @email 136327134@qq.com
 * @date 2022/10/9
 * @package crmeb\services\wechat\department
 */
class ServiceProvider implements ServiceProviderInterface
{

    /**
     * @param Container $app
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2022/10/9
     */
    public function register(Container $app)
    {
        $app['department'] = function ($app) {
            return new Client($app);
        };
    }
}

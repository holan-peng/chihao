<?php


namespace crmeb\services\wechat\contract;

/**
 * Interface ServeConfigInterface
 * @package crmeb\services\wechat\contract
 */
interface ServeConfigInterface
{

    /**
     * @param string $key
     * @param null $default
     * @return mixed
     */
    public function getConfig(string $key, $default = null);

}

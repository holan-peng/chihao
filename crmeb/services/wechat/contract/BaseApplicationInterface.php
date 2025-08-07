<?php


namespace crmeb\services\wechat\contract;

/**
 * Interface BaseApplicationInterface
 * @package crmeb\services\wechat\contract
 */
interface BaseApplicationInterface
{

    /**
     * @return mixed
     */
    public static function instance();

    /**
     * @return mixed
     */
    public function application();
}

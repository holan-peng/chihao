<?php


namespace app\services\wechat;


use app\dao\wechat\WechatKeyDao;
use app\services\BaseServices;

/**
 * 微信菜单
 * Class WechatMenuServices
 * @package app\services\wechat
 * @mixin WechatKeyDao
 */
class WechatKeyServices extends BaseServices
{
    /**
     * 构造方法
     * WechatMenuServices constructor.
     * @param WechatKeyDao $dao
     */
    public function __construct(WechatKeyDao $dao)
    {
        $this->dao = $dao;
    }

}

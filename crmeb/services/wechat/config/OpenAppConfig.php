<?php


namespace crmeb\services\wechat\config;

/**
 * 开放平台APP配置
 * Class OpenAppConfig
 * @package crmeb\services\wechat\config
 */
class OpenAppConfig extends OpenWebConfig
{

    /**
     * OpenAppConfig constructor.
     */
    public function init()
    {
        if ($this->init) {
            return;
        }
        $this->init = true;
        $this->appId = $this->appId ?: $this->config->getConfig('app.appid', '');
        $this->secret = $this->secret ?: $this->config->getConfig('app.secret', '');
        $this->token = $this->token ?: $this->config->getConfig('app.token', '');
        $this->aesKey = $this->aesKey ?: $this->config->getConfig('app.key', '');
    }
}

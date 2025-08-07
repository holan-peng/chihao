<?php


namespace app\dao\message\sms;

use app\dao\BaseDao;
use app\model\system\config\SystemConfig;

/**
 * 短信dao
 * Class SmsAdminDao
 * @package app\dao\message\sms
 */
class SmsAdminDao extends BaseDao
{
    /**
     * 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return SystemConfig::class;
    }

}

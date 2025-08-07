<?php


namespace crmeb\form\validate;

/**
 * 邮箱
 * Class EmailRules
 * @package crmeb\form\validate
 */
class EmailRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'email';
    }
}

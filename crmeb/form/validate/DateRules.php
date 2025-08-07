<?php


namespace crmeb\form\validate;

/**
 * 日期
 * Class DateRules
 * @package crmeb\form\validate
 */
class DateRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'date';
    }
}

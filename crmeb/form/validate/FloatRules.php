<?php


namespace crmeb\form\validate;

/**
 * 浮点
 * Class FloatRules
 * @package crmeb\form\validate
 */
class FloatRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'float';
    }
}

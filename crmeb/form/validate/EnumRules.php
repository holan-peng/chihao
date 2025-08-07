<?php


namespace crmeb\form\validate;

/**
 * 枚举
 * Class EnumRules
 * @package crmeb\form\validate
 */
class EnumRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'enum';
    }
}

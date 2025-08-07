<?php


namespace crmeb\form\validate;

/**
 * 布尔
 * Class BoolRules
 * @package crmeb\form\validate
 */
class BoolRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'boolean';
    }
}

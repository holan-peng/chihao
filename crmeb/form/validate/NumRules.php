<?php


namespace crmeb\form\validate;

/**
 * Class NumRules
 * @package crmeb\form\validate
 */
class NumRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'number';
    }
}

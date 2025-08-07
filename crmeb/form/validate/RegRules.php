<?php


namespace crmeb\form\validate;

/**
 * Class RegRules
 * @package crmeb\form\validate
 */
class RegRules extends BaseRules
{
    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'regexp';
    }
}

<?php


namespace crmeb\form\validate;

/**
 * Class ObjRules
 * @package crmeb\form\validate
 */
class ObjRules extends BaseRules
{
    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'object';
    }
}

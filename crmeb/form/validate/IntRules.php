<?php


namespace crmeb\form\validate;

/**
 * Class IntRules
 * @package crmeb\form\validate
 */
class IntRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'integer';
    }
}

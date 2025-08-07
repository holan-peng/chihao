<?php


namespace crmeb\form\validate;

/**
 * Class UrlRules
 * @package crmeb\form\validate
 */
class UrlRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'url';
    }
}

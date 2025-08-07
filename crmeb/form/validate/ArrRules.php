<?php


namespace crmeb\form\validate;


/**
 * 数组
 * Class ArrRules
 * @package crmeb\form\validate
 */
class ArrRules extends BaseRules
{

    /**
     * @return string
     */
    public static function getType(): string
    {
        return 'array';
    }
}

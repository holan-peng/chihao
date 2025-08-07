<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkChannelLimit;

/**
 * Class WorkChannelLimitDao
 * @package app\dao\work
 */
class WorkChannelLimitDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkChannelLimit::class;
    }
}

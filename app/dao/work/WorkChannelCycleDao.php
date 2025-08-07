<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkChannelCycle;

/**
 * Class WorkChannelCycleDao
 * @package app\dao\wechat\work
 */
class WorkChannelCycleDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkChannelCycle::class;
    }
}

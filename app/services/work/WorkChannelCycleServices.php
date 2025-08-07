<?php


namespace app\services\work;


use app\dao\work\WorkChannelCycleDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * 渠道码周期规则
 * Class WorkChannelCycleServices
 * @package app\services\work
 * @mixin WorkChannelCycleDao
 */
class WorkChannelCycleServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkChannelCycleServices constructor.
     * @param WorkChannelCycleDao $dao
     */
    public function __construct(WorkChannelCycleDao $dao)
    {
        $this->dao = $dao;
    }
}

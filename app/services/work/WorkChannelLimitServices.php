<?php


namespace app\services\work;


use app\dao\work\WorkChannelLimitDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * Class WorkChannelLimitServices
 * @package app\services\\work
 * @mixin WorkChannelLimitDao
 */
class WorkChannelLimitServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkChannelLimitServices constructor.
     * @param WorkChannelLimitDao $dao
     */
    public function __construct(WorkChannelLimitDao $dao)
    {
        $this->dao = $dao;
    }
}

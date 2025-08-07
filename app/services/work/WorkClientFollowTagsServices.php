<?php


namespace app\services\work;


use app\dao\work\WorkClientFollowTagsDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * 企业微信客户跟踪标签
 * Class WorkClientFollowTagsServices
 * @package app\services\work
 * @mixin WorkClientFollowTagsDao
 */
class WorkClientFollowTagsServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkClientFollowTagsServices constructor.
     * @param WorkClientFollowTagsDao $dao
     */
    public function __construct(WorkClientFollowTagsDao $dao)
    {
        $this->dao = $dao;
    }
}

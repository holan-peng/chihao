<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkClientFollowTags;

/**
 * 企业微信客户跟踪标签
 * Class WorkClientFollowTagsDao
 * @package app\dao\work
 */
class WorkClientFollowTagsDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkClientFollowTags::class;
    }

}

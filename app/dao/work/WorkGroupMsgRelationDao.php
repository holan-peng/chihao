<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkGroupMsgRelation;

/**
 * Class WorkGroupMsgRelationDao
 * @package app\dao\work
 */
class WorkGroupMsgRelationDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkGroupMsgRelation::class;
    }
}

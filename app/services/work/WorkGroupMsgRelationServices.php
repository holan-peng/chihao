<?php


namespace app\services\work;


use app\dao\work\WorkGroupMsgRelationDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * 企业微信群发关联表
 * Class WorkGroupMsgRelationServices
 * @package app\services\work
 * @mixin WorkGroupMsgRelationDao
 */
class WorkGroupMsgRelationServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkGroupMsgRelationServices constructor.
     * @param WorkGroupMsgRelationDao $dao
     */
    public function __construct(WorkGroupMsgRelationDao $dao)
    {
        $this->dao = $dao;
    }
}

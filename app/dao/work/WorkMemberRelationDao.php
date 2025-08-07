<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkMemberRelation;

/**
 * 企业微信成员关联表
 * Class WorkMemberRelationDao
 * @package app\dao\work
 */
class WorkMemberRelationDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkMemberRelation::class;
    }

    /**
     * @param array $where
     * @param array|string[] $field
     * @return array
     */
    public function getMemberRelationList(array $where, array $field = ['*'])
    {
        return $this->getModel()->where($where)->field($field)->select()->toArray();
    }
}

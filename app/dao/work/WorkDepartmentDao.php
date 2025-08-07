<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkDepartment;
use crmeb\traits\SearchDaoTrait;

/**
 * 企业微信部门
 * Class WorkDepartmentDao
 * @package app\dao\work
 */
class WorkDepartmentDao extends BaseDao
{

    use SearchDaoTrait;

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkDepartment::class;
    }
}

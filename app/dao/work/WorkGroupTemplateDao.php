<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkGroupTemplate;
use crmeb\traits\SearchDaoTrait;

/**
 * Class WorkGroupTemplateDao
 * @package app\dao\work
 */
class WorkGroupTemplateDao extends BaseDao
{

    use SearchDaoTrait;

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkGroupTemplate::class;
    }

}

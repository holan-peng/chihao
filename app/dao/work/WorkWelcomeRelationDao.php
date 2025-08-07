<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkWelcomeRelation;

/**
 * 企业微信欢迎语辅助
 * Class WorkWelcomeRelationDao
 * @package app\dao\work
 */
class WorkWelcomeRelationDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkWelcomeRelation::class;
    }
}

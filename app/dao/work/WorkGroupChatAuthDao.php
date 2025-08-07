<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkGroupChatAuth;
use crmeb\traits\SearchDaoTrait;

/**
 * 企业微信自动拉群
 * Class WorkGroupChatAuthDao
 * @package app\dao\work
 */
class WorkGroupChatAuthDao extends BaseDao
{

    use SearchDaoTrait;

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkGroupChatAuth::class;
    }
}

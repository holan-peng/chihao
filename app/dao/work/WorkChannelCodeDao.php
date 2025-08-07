<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkChannelCode;
use crmeb\traits\SearchDaoTrait;

/**
 * 企业微信渠道码
 * Class WorkChannelCodeDao
 * @package app\dao\work
 */
class WorkChannelCodeDao extends BaseDao
{

    use SearchDaoTrait;

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkChannelCode::class;
    }

}

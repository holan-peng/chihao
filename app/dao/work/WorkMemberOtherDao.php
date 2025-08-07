<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkMemberOther;

/**
 * 企业微信成员其他详细属性
 * Class WorkMemberOtherDao
 * @package app\dao\work
 */
class WorkMemberOtherDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkMemberOther::class;
    }
}

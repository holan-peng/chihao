<?php


namespace app\services\work;


use app\dao\work\WorkMemberOtherDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * Class WorkMemberOtherServices
 * @package app\services\\work
 * @mixin WorkMemberOtherDao
 */
class WorkMemberOtherServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkMemberOtherServices constructor.
     * @param WorkMemberOtherDao $dao
     */
    public function __construct(WorkMemberOtherDao $dao)
    {
        $this->dao = $dao;
    }
}

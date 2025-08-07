<?php


namespace app\services\work;


use app\dao\work\WorkWelcomeRelationDao;
use app\services\BaseServices;
use crmeb\traits\ServicesTrait;

/**
 * Class WorkWelcomeRelationServices
 * @package app\services\work
 * @mixin WorkWelcomeRelationDao
 */
class WorkWelcomeRelationServices extends BaseServices
{

    use ServicesTrait;

    /**
     * WorkWelcomeRelationServices constructor.
     * @param WorkWelcomeRelationDao $dao
     */
    public function __construct(WorkWelcomeRelationDao $dao)
    {
        $this->dao = $dao;
    }
}

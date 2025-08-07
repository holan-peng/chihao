<?php


namespace app\services\work;


use app\dao\work\WorkLabelDao;
use app\services\BaseServices;

/**
 * 企业微信标签
 * Class WorkLabelServices
 * @package app\services\\work
 * @mixin WorkLabelDao
 */
class WorkLabelServices extends BaseServices
{

    /**
     * WorkLabelServices constructor.
     * @param WorkLabelDao $dao
     */
    public function __construct(WorkLabelDao $dao)
    {
        $this->dao = $dao;
    }
}

<?php


namespace app\dao\work;


use app\dao\BaseDao;
use app\model\work\WorkLabel;

/**
 * 企业微信内部标签
 * Class WorkLabelDao
 * @package app\dao\work
 */
class WorkLabelDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return WorkLabel::class;
    }
}

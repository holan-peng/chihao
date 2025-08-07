<?php


namespace app\model\work;


use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * 企业微信客户跟踪标签
 * Class WorkClientFollowTags
 * @package app\model\work
 */
class WorkClientFollowTags extends BaseModel
{
    use ModelTrait;

    /**
     * @var string
     */
    protected $name = 'work_client_follow_tags';

    /**
     * @var bool
     */
    protected $autoWriteTimestamp = false;

    /**
     * @param $value
     * @return false|string
     */
    public function getCreateTimeAttr($value)
    {
        return date('Y-m-d H:i:s', $value);
    }
}

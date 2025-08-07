<?php


namespace app\model\work;


use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * 企业微信成员关联表
 * Class WorkMemberRelation
 * @package app\model\work
 */
class WorkMemberRelation extends BaseModel
{
    use ModelTrait;

    /**
     * @var string
     */
    protected $name = 'work_member_relation';

    /**
     * @var string
     */
    protected $key = 'id';

    /**
     * @var bool
     */
    protected $autoWriteTimestamp = false;
}

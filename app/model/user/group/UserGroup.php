<?php


namespace app\model\user\group;

use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * 用户分组
 * Class UserGroup
 * @package app\model\user\group
 */
class UserGroup extends BaseModel
{
    use ModelTrait;

    /**
     * 数据表主键
     * @var string
     */
    protected $pk = 'id';

    /**
     * 模型名称
     * @var string
     */
    protected $name = 'user_group';
}

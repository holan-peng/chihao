<?php


namespace app\model\user\level;

use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * 用户等级任务
 * Class SystemUserTask
 * @package app\model\user\level
 */
class SystemUserTask extends BaseModel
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
    protected $name = 'system_user_task';
}

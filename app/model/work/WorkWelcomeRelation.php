<?php


namespace app\model\work;


use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * Class WorkWelcomeRelation
 * @package app\model\work
 */
class WorkWelcomeRelation extends BaseModel
{

    use ModelTrait;

    /**
     * @var string
     */
    protected $name = 'work_welcome_relation';

    /**
     * @var string
     */
    protected $key = 'id';

    public function member()
    {
        return $this->hasOne(WorkMember::class, 'userid', 'userid');
    }
}

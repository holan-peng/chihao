<?php


namespace app\model\user\member;


use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;
use think\Model;

/**
 * Class MemberShip
 * @package app\model\user\member
 */
class MemberShip extends BaseModel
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
    protected $name = 'member_ship';

	/**
	 * @param Model $query
	 * @param $value
	 */
	public function searchIsDelAttr($query, $value)
	{
		if ($value !== '') $query->where('is_del', $value);
	}
}

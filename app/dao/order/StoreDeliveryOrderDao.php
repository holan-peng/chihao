<?php


namespace app\dao\order;


use app\dao\BaseDao;
use app\model\order\StoreDeliveryOrder;

/**
 * 发货订单
 * Class StoreDeliveryOrderDao
 * @package app\dao\order
 */
class StoreDeliveryOrderDao extends BaseDao
{

    /**
     * @return string
     */
    protected function setModel(): string
    {
        return StoreDeliveryOrder::class;
    }

	/**
 	* 获取列表
	* @param array $where
	* @param string $field
	* @param int $page
	* @param int $limit
	* @param array $with
	* @return array
	* @throws \think\db\exception\DataNotFoundException
	* @throws \think\db\exception\DbException
	* @throws \think\db\exception\ModelNotFoundException
	 */
    public function getList(array $where, string $field = '*', int $page = 0, int $limit = 0, array $with = [])
    {
        return $this->search($where)->field($field)->when($with, function($query) use ($with) {
			$query->with($with);
		})->when($page && $limit, function($query) use ($page, $limit) {
			$query->page($page, $limit);
		})->order('id desc')->select()->toArray();
    }



}

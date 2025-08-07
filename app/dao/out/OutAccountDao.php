<?php


namespace app\dao\out;

use app\dao\BaseDao;
use app\model\out\OutAccount;

/**
 * 对外接口dao
 * Class StoreServiceDao
 * @package app\dao\service
 */
class OutAccountDao extends BaseDao
{


    /**
     * 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return OutAccount::class;
    }

    /**
     * 列表
     * @param array $where
     * @param int $page
     * @param int $limit
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function getList(array $where = [], int $page = 0, int $limit = 0)
    {
        return $this->search($where)->when($page && $limit, function ($query) use ($page, $limit) {
            $query->page($page, $limit);
        })->select()->toArray();
    }

}

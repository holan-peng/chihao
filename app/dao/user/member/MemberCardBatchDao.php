<?php


namespace app\dao\user\member;


use app\dao\BaseDao;
use app\model\user\member\MemberCardBatch;

/**
 * Class MemberCardBatchDao
 * @package app\dao\user\member
 */
class MemberCardBatchDao extends BaseDao
{
    /** 设置模型
     * @return string
     */
    protected function setModel(): string
    {
        return MemberCardBatch::class;
    }


    /**
     * 获取会员卡批次列表
     * @param array $where
     * @param int $page
     * @param int $limit
     * @param string $order
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function getList(array $where, int $page = 0, int $limit = 0, string $order = '')
    {
        return $this->search($where)
            ->order(($order ? $order . ' ,' : '') . 'sort desc,id desc')
            ->page($page, $limit)->select()->toArray();
    }


}

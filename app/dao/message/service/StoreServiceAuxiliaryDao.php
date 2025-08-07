<?php


namespace app\dao\message\service;


use app\dao\other\queue\QueueAuxiliaryDao;

/**
 * 客服辅助表
 * Class StoreServiceAuxiliaryDao
 * @package app\dao\message\service
 */
class StoreServiceAuxiliaryDao extends QueueAuxiliaryDao
{

    /**
     * 搜索
     * @param array $where
     * @return \crmeb\basic\BaseModel|mixed|\think\Model
     */
    protected function search(array $where = [])
    {
        return parent::search($where)->where('type', 0);
    }

}


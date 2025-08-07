<?php


namespace app\services\product\product;


use app\dao\product\product\StoreProductCateDao;
use app\services\BaseServices;
use app\services\product\category\StoreProductCategoryServices;

/**
 * Class StoreProductCateService
 * @package app\services\product\product
 * @mixin StoreProductCateDao
 */
class StoreProductCateServices extends BaseServices
{
    public function __construct(StoreProductCateDao $dao)
    {
        $this->dao = $dao;
    }

    /**
     * 保存商品分类关联
     * @param int $id
     * @param array $cate_id
     * @param int $is_show
     * @return bool
     */
    public function saveCate(int $id, array $cate_id, int $is_show = 0)
    {
        $cateData = [];
		if ($cate_id) {
			$time = time();
			/** @var StoreProductCategoryServices $storeCategoryServices */
			$storeCategoryServices = app()->make(StoreProductCategoryServices::class);
			$cateGory = $storeCategoryServices->getColumn([['id', 'IN', $cate_id]], 'id,pid', 'id');
			foreach ($cate_id as $cid) {
				if ($cid && isset($cateGory[$cid]['pid'])) {
					$cateData[] = ['product_id' => $id, 'cate_id' => $cid, 'cate_pid' => $cateGory[$cid]['pid'], 'status' => $is_show, 'add_time' => $time];
				}
			}
		}
        $this->change($id, $cateData);
        return true;
    }

    /**
     * 商品添加修改商品分类关联
     * @param $id
     * @param $cateData
     */
    public function change($id, $cateData)
    {
        $this->dao->delete(['product_id' => $id]);
        if ($cateData) $this->dao->saveAll($cateData);
    }


}

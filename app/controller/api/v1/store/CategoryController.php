<?php

namespace app\controller\api\v1\store;

use app\services\product\category\StoreProductCategoryServices;
use think\Request;

/**
 * Class CategoryController
 * @package app\controller\api\v1\store
 */
class CategoryController
{
    protected $services;

    public function __construct(StoreProductCategoryServices $services)
    {
        $this->services = $services;
    }

    /**
     * 获取分类列表
     * @return mixed
     */
    public function category(Request $request)
    {
        $where = $request->getMore([
            ['pid', 0],
        ]);
        $category = $this->services->getCategory($where);
        return app('json')->success($category);
    }
}

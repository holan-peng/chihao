<?php

declare (strict_types=1);

namespace app\services\activity\live;


use app\dao\activity\live\LiveRoomGoodsDao;
use app\services\BaseServices;

/**
 * 直播间关联商品
 * Class LiveRoomGoodsServices
 * @package app\services\activity\live
 * @mixin LiveRoomGoodsDao
 */
class LiveRoomGoodsServices extends BaseServices
{
	/**
	* @param LiveRoomGoodsDao $dao
	 */
    public function __construct(LiveRoomGoodsDao $dao)
    {
        $this->dao = $dao;
    }
}

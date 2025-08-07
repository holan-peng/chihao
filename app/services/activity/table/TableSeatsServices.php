<?php

declare (strict_types=1);

namespace app\services\activity\table;

use app\services\BaseServices;
use app\dao\activity\table\TableSeatsDao;

/**
 *
 * Class TableSeatsServices
 * @package app\services\activity\table
 * @mixin TableSeatsDao
 */
class TableSeatsServices extends BaseServices
{

    /**
     * UserCollageServices constructor.
     * @param TableSeatsDao $dao
     */
    public function __construct(TableSeatsDao $dao)
    {
        $this->dao = $dao;
    }

    /**获取餐桌座位数
     * @param int $storeId
     * @return array
     */
    public function tableSeatsList(int $storeId)
    {
        return $this->dao->tableSeats($storeId, []);
    }
}

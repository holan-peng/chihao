<?php

namespace app\model\activity\table;

use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 *  拼单Model
 * Class TableSeats
 * @package app\model\activity\table
 */
class TableSeats extends BaseModel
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
    protected $name = 'table_seats';

    /**
     * 添加时间获取器
     * @param $value
     * @return false|string
     */
    protected function getAddTimeAttr($value)
    {
        if ($value) return date('Y-m-d H:i:s', (int)$value);
        return '';
    }

}

<?php

namespace app\model\supplier;

use app\model\user\User;
use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;
use think\Model;

/**
 * 小票模型模型
 * Class SystemSupplier
 * @package app\model\store
 */
class SupplierTicketPrint extends BaseModel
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
    protected $name = 'supplier_ticket_print';

}

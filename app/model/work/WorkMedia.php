<?php


namespace app\model\work;


use crmeb\basic\BaseModel;
use crmeb\traits\ModelTrait;

/**
 * Class WorkMedia
 * @package app\model\work
 */
class WorkMedia extends BaseModel
{

    use ModelTrait;

    /**
     * @var string
     */
    protected $name = 'work_media';

    /**
     * @var string
     */
    protected $key = 'id';

    /**
     * @var string
     */
    protected $autoWriteTimestamp = 'int';

    /**
     * @param $query
     * @param $value
     */
    public function searchMd5PathAttr($query, $value)
    {
        $query->where('md5_path', $value);
    }

    /**
     * @param $query
     * @param $value
     */
    public function searchTypeAttr($query, $value)
    {
        $query->where('type', $value);
    }

}

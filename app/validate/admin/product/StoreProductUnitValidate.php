<?php

namespace app\validate\admin\product;

use think\Validate;

class StoreProductUnitValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名'    =>    ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'name' => ['require', 'length' => '1,15'],
    ];

    /**
     * 定义错误信息
     * 格式：'字段名.规则名'    =>    '错误信息'
     *
     * @var array
     */
    protected $message = [
        'name.require' => '请填写单位名称',
        'name.length' => '单位名称长度超过限制',
    ];

    protected $scene = [
        'save' => ['name'],
    ];
}

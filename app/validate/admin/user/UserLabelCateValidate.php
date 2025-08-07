<?php


namespace app\validate\admin\user;


use think\Validate;

/**
 * Class UserLabelCateValidate
 * @package app\validate\admin\user
 */
class UserLabelCateValidate extends Validate
{

    /**
     * 定义验证规则
     * 格式：'字段名'    =>    ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'name' => 'require',
        'sort' => 'require|number'
    ];

    /**
     * 定义错误信息
     * 格式：'字段名.规则名'    =>    '错误信息'
     *
     * @var array
     */
    protected $message = [
        'name.require' => '请填写标签分类名称',
        'sort.require' => '请填写标签分类排序',
        'sort.number' => '标签分类必须为数字'
    ];
}

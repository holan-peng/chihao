<?php

namespace app\validate\cashier;

use think\Validate;

class LoginValidate extends Validate
{
    /**
     * 定义验证规则
     * 格式：'字段名'    =>    ['规则1','规则2'...]
     *
     * @var array
     */
    protected $rule = [
        'account' => ['require', 'alphaDash', 'length:4,64'],
        'pwd' => ['require', 'length:4,64'],
    ];

    /**
     * 定义错误信息
     * 格式：'字段名.规则名'    =>    '错误信息'
     *
     * @var array
     */
    protected $message = [
        'account.require' => '请填写收银台账号',
        'account.alphaDash' => '收银台账号应为数字、字母',
		'account.length' => '收银台账号长度4-64位字符',
        'pwd.require' => '请输入密码',
		'pwd.length' => '密码长度4-64位字符',
    ];

    protected $scene = [

    ];


}

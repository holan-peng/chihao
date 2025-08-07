<?php
namespace app\validate\admin\agency;

use think\Validate;

class ManagerUpdateValidate extends Validate{
    protected $rule = [
        'name'  =>  'require',
        'uid' =>  'require|number|gt:0',
        'manager_level' =>  'require|number|gt:0',
        'phone' =>  'require|mobile',
    ];

    protected $message = [
        'name.require' => '请填写名称',
        'phone.require' => '请填写联系电话',
        'uid.require' => '请绑定用户',
        'manager_level.require' => '请选择职务',
    ];
}
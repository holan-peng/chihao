<?php
namespace app\validate\admin\agency;

use think\Validate;

class AgencyValidate extends Validate{
    protected $rule = [
        'name'  =>  'require',
        'level' =>  'require|integer',
        'initiator' =>  'require|integer',
        'status' =>  'require|integer',
        'uid' =>  'require|integer',
        'parent_id' =>  'require|integer',
        'city' =>  'require',
        'phone' =>  'require|mobile',
    ];

    protected $message = [
        'name.require' => '请填写代理名称',
        'level.require' => '请填写代理等级',
        'level.integer' => '请填写代理等级',
        'initiator.integer' => '请填写代理是否发起人',
        'initiator.require' => '请填写代理是否发起人',
        'status.require' => '请填写状态',
        'status.integer' => '请填写状态',
        'uid.integer' => '请填写代理人',
        'uid.require' => '请填写代理人',
        'parent_id.require' => '请填写上级代理',
        'city.require' => '请填写所属地市',
        'phone.require' => '请填写联系电话',

    ];
}
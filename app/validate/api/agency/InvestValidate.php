<?php

namespace app\validate\api\agency;

use think\Validate;

class InvestValidate extends Validate{
    protected $rule =   [
        'name'  => 'require',
        'uid'  => 'require|integer',
        'level'  => 'require|integer',
        'phone' => 'require|mobile',
        'remit_from' => 'require',
        // 'initiator'  => 'require|integer',
        // 'province'  => 'require',
        // 'city'  => 'require',
        // 'licence'  => 'require'
    ];

    protected $message  =   [
        'name.require' => '代理名称不能为空',
        'uid.require' => '代理名称不能为空',
        'uid.integer' => '代理名称不能为空',
        'remit_from.require' => '汇款人不能为空',
        'level.require' => '代理等级不能为空',
        'level.integer' => '代理等级不能为空',
        'phone.require' => '请填写电话号码'
        // 'province.require' => '所在省不能为空',
        // 'city.require' => '所在市不能为空',
        // 'initiator.require' => '是否发起人不能为空',
        // 'licence.require' => '请上传营业执照',
    ];
}
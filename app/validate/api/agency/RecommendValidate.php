<?php

namespace app\validate\api\agency;

use think\Validate;

class RecommendValidate extends Validate{
    protected $rule =   [
        'uid'  => 'require|integer',
        'recommend_id'  => 'require|integer',
        'level'  => 'require|integer',
        'name' => 'require',
        // 'deposit'  => 'require',
    ];

    protected $message  =   [
        'uid.require' => '申请人不能为空',
        'uid.integer' => '申请人不能为空', 
        'recommend_id.require' => '推荐人不能为空',
        'recommend_id.integer' => '推荐人不能为空',
        'level.require' => '推荐等级不能为空',
        'level.integer' => '推荐等级不能为空',
        'name.require' => '代理名称不能为空',
        // 'deposit.require' => '投资款凭证不能为空',
    ];
}
<?php

namespace app\validate\api\agency;

use think\Validate;

class ScoreWithdraw extends Validate{
    protected $rule =   [
        'amount'  => 'require',
        //'invoice'  => 'require',
        'account'  => 'require',
        // 'bank'  => 'require',
        'bank_name'  => 'require',
        'licence'  => 'require',
        'uid'=>'require|integer',
        'agency_id'=>'require|integer',
    ];

    protected $message  =   [
        'amount.require' => '需要填写要提醒的积分数额',
        //'invoice.require' => '需要提交发票',
        'account.require' => '需要填写账户信息',
        // 'bank.require' => '需要填写银行信息',
        'bank_name.require' => '需要填写银行信息',
        'licence.require' => '需要填写营业执照',
        'uid.require'=>'请先登录',
        'agency_id.require'=>'请先登录'
    ];
}

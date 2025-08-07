<?php


namespace app\validate\admin\work;

use think\Validate;

class WechatWorkChannelCodeValidate extends Validate
{

    /**
     * @var array
     */
    protected $rule = [
        'name' => 'require',
        'reserve_userid' => 'require',
        'cate_id' => 'require',
        'label_id' => 'require',
        'welcome_words' => 'require',
    ];

    /**
     * @var array
     */
    protected $message = [
        'name.require' => '请填写渠道二维码名称',
        'reserve_userid.require' => '请选择渠道二维码备用成员',
        'cate_id.require' => '请选择渠道二维码分类',
        'label_id.require' => '请选择渠道二维码标签',
        'welcome_words.require' => '请填写渠道二维码欢迎语',
    ];
}

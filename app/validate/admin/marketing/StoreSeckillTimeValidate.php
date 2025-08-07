<?php

namespace app\validate\admin\marketing;

use think\Validate;

class StoreSeckillTimeValidate extends Validate
{

	protected $rule = [
		'time|时间选择' => 'require',
		'status|状态'        => 'require|in:0,1',
		'pic|图片' => 'require',
	];

}

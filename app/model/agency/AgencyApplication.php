<?php

namespace app\model\agency;

use think\Model;
use app\model\user\User;

class AgencyApplication extends Model{
    protected $autoWriteTimestamp = 'datetime';

    public function user()
    {
        return $this->belongsTo(User::class, 'uid','uid');
    }
}
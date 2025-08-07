<?php

namespace app\model\agency;

use think\Model;
use app\model\user\User;

class AgencyPurchaseLog extends Model{
    protected $autoWriteTimestamp = 'datetime';

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

}
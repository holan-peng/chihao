<?php

namespace app\model\manager;

use think\Model;
use app\model\agency\Agency;

class ManagerShare extends Model{
    protected $autoWriteTimestamp = 'datetime';

    public function agency(){
        return $this->belongsTo(Agency::class, 'uid','uid');
    }
}
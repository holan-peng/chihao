<?php

namespace app\model\agency;

use think\Model;
use think\model\concern\SoftDelete;

class AgencyConsumer extends Model{
    use SoftDelete;
    protected $autoWriteTimestamp = 'datetime';

    public function agency(){
        return $this->belongsTo(Agency::class);
    }
}
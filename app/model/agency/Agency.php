<?php

namespace app\model\agency;

use think\Model;
use app\model\user\User;
use think\model\concern\SoftDelete;


class Agency extends Model{
    use SoftDelete;
    protected $autoWriteTimestamp = 'datetime';


    public function user()
    {
        return $this->belongsTo(User::class, 'uid','uid');
    }

    public function purchaseLog(){
        return $this->hasMany(AgencyPurchaseLog::class,'agency_id','id');
    }

    public function consumer(){
        return $this->hasMany(AgencyConsumer::class,'agency_id','id');
    }
}
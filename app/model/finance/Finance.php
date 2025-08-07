<?php

namespace app\model\finance;

use think\Model;
use think\model\concern\SoftDelete;


class Finance extends Model{
    use SoftDelete;
    protected $autoWriteTimestamp = 'datetime';


   
}
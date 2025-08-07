<?php
namespace app\listener\order;

use crmeb\interfaces\ListenerInterface;
use app\model\agency\Agency;
use app\model\user\User;

class RestoreUserName implements ListenerInterface{
    public function handle($event):void{
        [$uid] = $event;
        $userName = Agency::where('uid',$uid)->value('name');
        $user = User::where('uid',$uid)->find();
        $user->real_name = $userName;
        $user->save();

    }

}
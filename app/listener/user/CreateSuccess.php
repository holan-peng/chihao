<?php


namespace app\listener\user;


use crmeb\interfaces\ListenerInterface;

class CreateSuccess implements ListenerInterface
{

    public function handle($event): void
    {
        event('get.config');
    }
}

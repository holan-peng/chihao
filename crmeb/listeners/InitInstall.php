<?php




namespace crmeb\listeners;


use app\listener\system\AutoConfig;
use crmeb\interfaces\ListenerInterface;
use Swoole\Lock;
use think\facade\Event;

/**
 * 安装检测
 */
class InitInstall implements ListenerInterface
{

    public function handle($event): void
    {
        if (!extension_loaded('swoole_loader')) {
            $swoole = '<span class="correct_span">&radic;</span> 已安装';
        } else {
            $swoole = '<a href="/install/compiler" target="_blank"><span class="correct_span error_span">&radic;</span> 点击查看帮助</a>';
        }
    }
}

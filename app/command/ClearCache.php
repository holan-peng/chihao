<?php

namespace app\command;


use think\console\Command;
use think\console\Input;
use think\console\Output;
use think\facade\Log;
use crmeb\services\CacheService;
use crmeb\services\FileService;

class ClearCache extends Command
{
    protected function configure()
    {
        // 指令配置
        $this->setName('clear:cache')
            ->setDescription('已删除缓存');
    }

    protected function execute(Input $input, Output $output)
    {
        try {
            FileService::delDir(root_path() . 'runtime');
        } catch (\Exception $e) {
            Log::info('删除缓存错误：' . $e->getMessage());
        }
        $output->info('执行成功:已删除缓存');
    }

}

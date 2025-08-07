<?php


namespace app\jobs;


use crmeb\basic\BaseJobs;
use crmeb\traits\QueueTrait;

/**
 * 测试队列
 * Class BatchHandleJob
 * @package app\jobs
 */
class TestJob extends BaseJobs
{
    use QueueTrait;

    public function doJob()
    {
        \think\facade\Log::eroor('队列执行了');
    }
}

<?php


namespace app\jobs\notice;


use app\services\message\SystemMessageServices;
use crmeb\basic\BaseJobs;
use crmeb\traits\QueueTrait;
use think\facade\Log;


/**
 * 站内信
 * Class SystemMsgJob
 * @package app\jobs\notice
 */
class SystemMsgJob extends BaseJobs
{
    use QueueTrait;

    /**
 	* 发送站内信
	* @param $uid
	* @param $noticeInfo
	* @param $data
 	* @param $type
	* @return bool
	 */
    public function doJob($uid, $noticeInfo, $data, $type = 1)
    {
		if (!$uid || !$noticeInfo) {
			return true;
		}
        try {
			$title = $noticeInfo['system_title'];
			$str = $noticeInfo['system_text'];
			foreach ($data as $key => $item) {
				$str = str_replace('{' . $key . '}', $item, $str);
				$title = str_replace('{' . $key . '}', $item, $title);
			}

			$sdata = [];
			$sdata['mark'] = $noticeInfo['mark'];
			$sdata['uid'] = $uid;
			$sdata['content'] = $str;
			$sdata['title'] = $title;
			$sdata['type'] = $type;
			$sdata['add_time'] = time();
			/** @var SystemMessageServices $systemMessageServices */
			$systemMessageServices = app()->make(SystemMessageServices::class);
			$systemMessageServices->save($sdata);
        } catch (\Throwable $e) {
            Log::error('发送站内信失败,原因:' . $e->getMessage());
        }
		return true;
    }
}

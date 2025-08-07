<?php


namespace app\listener\work;


use app\services\work\WorkChannelCodeServices;
use crmeb\interfaces\ListenerInterface;
use crmeb\services\wechat\Work;
use think\exception\ValidateException;

/**
 * 编辑客户标签事件
 * Class ClientLabelListener
 * @package app\listener\work
 */
class ClientLabelListener implements ListenerInterface
{

    /**
     * @param $event
     */
    public function handle($event): void
    {
        [$state, $userId, $externalUserID] = $event;

        //渠道码id
        $channelId = 0;
        if (false !== strstr($state, 'channelCode-')) {
            $channelId = (int)str_replace('channelCode-', '', $state);
        }

        //获取用户标签
        $labelId = [];
        if ($channelId) {
            /** @var WorkChannelCodeServices $channelService */
            $channelService = app()->make(WorkChannelCodeServices::class);
            $labelId = $channelService->value(['id' => $channelId], 'label_id');
            $labelId = is_string($labelId) ? json_decode($labelId, true) : $labelId;
        }

        //编辑客户企业标签
        if ($labelId) {
            $resTage = Work::markTags($userId, $externalUserID, $labelId);
            if (0 !== $resTage['errcode']) {
                throw new ValidateException($resTage['errmsg']);
            }
        }
    }
}

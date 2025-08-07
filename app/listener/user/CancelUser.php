<?php


namespace app\listener\user;

use app\services\message\service\StoreServiceServices;
use app\services\message\SystemMessageServices;
use app\services\store\DeliveryServiceServices;
use app\services\store\SystemStoreStaffServices;
use app\services\user\CancelUserServices;
use app\services\work\WorkClientServices;
use app\services\work\WorkMemberServices;
use crmeb\interfaces\ListenerInterface;
use app\services\activity\collage\UserCollagePartakeServices;

/**
 * 注销用户事件
 */
class CancelUser implements ListenerInterface
{
    public function handle($event): void
    {
        [$uid] = $event;
        /** @var CancelUserServices $cancelUserServices */
        $cancelUserServices = app()->make(CancelUserServices::class);
        $cancelUserServices->cancelUser((int)$uid);
        /** @var WorkClientServices $service */
        $service = app()->make(WorkClientServices::class);
        $service->unboundUser((int)$uid);
        /** @var WorkMemberServices $memberService */
        $memberService = app()->make(WorkMemberServices::class);
        $memberService->unboundUser((int)$uid);
		/** @var SystemMessageServices $systemMessageServices */
		$systemMessageServices = app()->make(SystemMessageServices::class);
		$systemMessageServices->update(['uid' => $uid], ['is_del' => 1]);
        /** @var UserCollagePartakeServices $partakeService */
        $partakeService = app()->make(UserCollagePartakeServices::class);
        $partakeService->logOffUserCollagePartake((int)$uid);
		/** @var StoreServiceServices $StoreServiceServices */
		$StoreServiceServices = app()->make(StoreServiceServices::class);
		$StoreServiceServices->update(['uid' => $uid], ['is_del' => 1]);
		/** @var SystemStoreStaffServices $staffServices */
		$staffServices = app()->make(SystemStoreStaffServices::class);
		$staffServices->cancelUserDel((int)$uid);
		/** @var DeliveryServiceServices $deliveryServices */
		$deliveryServices = app()->make(DeliveryServiceServices::class);
		$deliveryServices->update(['uid' => $uid], ['is_del' => 1]);


        event('user.update');
    }
}

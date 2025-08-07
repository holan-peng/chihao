<?php

namespace app\services\pay;
use app\services\BaseServices;
use app\services\agency\AgencyCoinServices;
use app\services\order\StoreOrderServices;
use app\services\order\StoreOrderSuccessServices;
use app\services\agency\AgencyServices;
use app\services\user\UserServices;
use think\exception\ValidateException;

class CoinPayServices extends BaseServices{


    /**
     * 订单金币支付
     * @param array $orderInfo
     * @param $uid
     * @return bool[]|string[]
     */
    public function coinOrderPay(array $orderInfo, $uid){
        if (!$orderInfo) {
            throw new ValidateException('订单不存在');
        }

        if ($orderInfo['paid']) {
            throw new ValidateException('该订单已支付!');
        }
        $type = 'pay_product';
        if (isset($orderInfo['member_type'])) {
            $type = 'pay_member';
        }
        $agencyService = app()->make(AgencyServices::class);
        $agencyInfo = $agencyService->infoByUid($uid);
        $agencyId = $agencyInfo['id'];
        $coinservice = app()->make(AgencyCoinServices::class);
        $availableCoin = $coinservice->availableAmount($agencyId);
        if ($availableCoin < $orderInfo['pay_price']) {
            return ['status' => 'pay_deficiency', 'msg' => '金币不足' . floatval($orderInfo['pay_price'])];
        }
        /** @var UserServices $services */
        $services = app()->make(UserServices::class);
        $userInfo = $services->getUserInfo($uid);
        // if ($userInfo['now_money'] < $orderInfo['pay_price']) {
        //     return ['status' => 'pay_deficiency', 'msg' => '余额不足' . floatval($orderInfo['pay_price'])];
        // }

        $this->transaction(function () use ($orderInfo, $coinservice,$agencyId,$userInfo) {
            $id = $orderInfo['id'] ?? 0;
            /** @var StoreOrderServices $orderSerives */
            $orderSerives = app()->make(StoreOrderServices::class);
            $orderInfo = $orderSerives->get($id);
            if (!$orderInfo) {
                throw new ValidateException('订单不存在');
            }
            $orderInfo = $orderInfo->toArray();
            //写入余额记录
            $coinservice->disburse($agencyId,(string)$orderInfo['pay_price'],(string)$orderInfo['order_id']);
            /** @var StoreOrderSuccessServices $orderServices */
            $orderServices = app()->make(StoreOrderSuccessServices::class);
            $res = $orderServices->paySuccess($orderInfo, PayServices::COIN_PAY, ['userInfo' => $userInfo]);//余额支付成功
            if (!$res) {
                throw new ValidateException('金币支付失败!');
            }
        });
        return ['status' => true];
    }
}
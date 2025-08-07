<?php

namespace app\services\finance;

use app\model\finance\Finance;
use app\services\BaseServices;
use think\facade\Db;
use crmeb\exceptions\AdminException;
use app\services\activity\discounts\StoreDiscountsServices;
use crmeb\services\CacheService;
use app\services\order\StoreCartServices;

use app\services\order\StoreOrderServices;
use app\services\product\shipping\ShippingTemplatesServices;
use app\services\order\StoreOrderCreateServices;
use app\services\pay\CoinPayServices;
use app\services\user\UserAddressServices;
use think\exception\ValidateException;


class FinanceServices extends BaseServices
{



    /**
     * 返回配货产品及相关信息
     * @param int $uid
     */
    public function getProduct($id)
    {
        $applicationInfo = Db::name('agency_application')->where('id', $id)->find();
        $first_investment = get_sys_config('first_investment');

        $attrValue = Db::name('store_product_attr_value')->where('id',  get_sys_config('first_investment_goods'))->find();
        $prdouct = Db::name('store_product')->where('id', $attrValue['product_id'])->find();

        $prdouct['attrValue'] = $attrValue;


        $prdouct['level'] = $applicationInfo['level'];

        // switch ($prdouct['level']) {
        //     case '1':
        //         $price = $attrValue['price_a'];
        //         break;
        //     case '2':
        //         $price = $attrValue['price_b'];
        //         break;
        //     case '3':
        //         $price = $attrValue['price_c'];
        //         break;
        // }
        $price = $attrValue['price'];

        //当前申请投资金额
        $prdouct['investment_amount'] = json_decode($first_investment, true)[$prdouct['level']];

        $prdouct['distribution_num'] = intval(bcdiv($prdouct['investment_amount'], $price, 3));

        return ($prdouct);
    }

    /**
     * 下单
     * @param int $uid
     */
    public function confirm($id)
    {
        $applicationInfo = Db::name('agency_application')->where('id', $id)->find();
        $first_investment = get_sys_config('first_investment');
        $attrValue = Db::name('store_product_attr_value')->where('id', get_sys_config('first_investment_goods'))->find();


        //判断是否完成配货
        if ($applicationInfo['distribution_id'])
            throw new ValidateException('请勿重复配货！');

        // switch ($applicationInfo['level']) {
        //     case '1':
        //         $price = $attrValue['price_a'];
        //         break;
        //     case '2':
        //         $price = $attrValue['price_b'];
        //         break;
        //     case '3':
        //         $price = $attrValue['price_c'];
        //         break;
        // }

        $price = $attrValue['price'];
        //当前申请投资金额
        $investment_amount = json_decode($first_investment, true)[$applicationInfo['level']];
        $distribution_num = intval(bcdiv($investment_amount, $price, 3));

        $cartInfo = $this->addCart($attrValue['product_id'], $distribution_num, $applicationInfo['uid']);
        if (!$cartInfo['cartId'])
            throw new ValidateException('配货异常请重试');

        $OrderInfo = $this->confirmOrder($cartInfo['cartId'], $applicationInfo['uid']);

        if (!$OrderInfo['orderKey'])
            throw new ValidateException('订单插入异常');

        $this->create($applicationInfo['uid'], $OrderInfo['orderKey'], $id);
    }




    /**
     * 购物车 添加
     * @param Request $request
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function addCart($productId = 0, $cartNum = 1, $uid = 0)
    {
        if (!$productId) {
            return app('json')->fail('参数错误');
        }
        $type = 0;

        $activityId = 0;
        $CartServices = app()->make(StoreCartServices::class);


        [$cartIds, $cartNum] = $CartServices->setCart($uid, (int)$productId, (int)$cartNum, '', $type, true, (int)$activityId, 0, false);

        if (!$cartIds) {
            return false;
        } else {
            return ['cartId' => $cartIds, 'cartNum' => $cartNum];
        }
    }


    /**
     * 订单确认
     * @param Request $request
     * @param ShippingTemplatesServices $services
     * @return mixed
     * @throws \Psr\SimpleCache\InvalidArgumentException
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function confirmOrder($cartId, $uid)
    {
        $StoreOrderServices = app()->make(StoreOrderServices::class);

        $new = 1;
        $shippingType = 1;
        $couponId = 0;
        $storeId = 0;
        $addressId = 0;

        if (!$cartId) {
            return app('json')->fail('请提交购买的商品');
        }

        $user = Db::name('user')->where('uid', $uid)->find();


        return $StoreOrderServices->getOrderConfirmData($user, $cartId, !!$new, (int)$addressId, (int)$shippingType, (int)$storeId, (int)$couponId);
    }



    /**
     * 订单创建
     * @param Request $request
     * @param StoreOrderCreateServices $createServices
     * @param $key
     * @return mixed
     * @throws \Psr\SimpleCache\InvalidArgumentException
     * @throws \think\Exception
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function create($uid, $key, $agency_application_id)
    {


        $createServices = app()->make(StoreOrderCreateServices::class);

        $StoreOrderServices = app()->make(StoreOrderServices::class);
        $cartGroup = $StoreOrderServices->getCacheOrderInfo($uid, $key);



        $cartInfo = $cartGroup['cartInfo'];
        if (!$cartInfo) {
            throw new ValidateException('订单已过期或提交的商品不在送达区域');
        }

        $cartInfo = $cartGroup['cartInfo'];
        $product_type = $cartInfo[0]['productInfo']['product_type'] ?? 0;
        $addressServices = app()->make(UserAddressServices::class);
        if (!$addressInfo = $addressServices->getOne(['uid' => $uid, 'is_default' => 1, 'is_del' => 0]))
            throw new ValidateException('无默认收货地址');
        $payType = strtolower('coin');
        $addressInfo = $addressInfo->toArray();

        $addressId = $addressInfo['id'];

        $userInfo = Db::name('user')->where('uid', $uid)->find();

        $useIntegral = 0;
        $couponId = 0;
        $mark = '';
        $pinkId = 0;
        $isChannel = 2;
        $shipping_type = 1;
        $storeId = 0;
        $news = 1;
        $customForm = [];
        $invoice_id = 0;
        $collate_code_id = 0;
        $from = 'Finance';
        try {
            $msg = '';
            $order = $createServices->createOrder($uid, $key, $cartGroup, (int)$addressId, $payType, $addressInfo, $userInfo, !!$useIntegral, $couponId, $mark, $pinkId, $isChannel, $shipping_type, $storeId, !!$news, $customForm, (int)$invoice_id, $from, (int)$collate_code_id, false);
        } catch (\Throwable $e) {
            $order = false;
            $msg = $e->getMessage();
            throw new ValidateException('订单生成失败，原因：' . $msg . $e->getFile() . $e->getLine());
        }


        if ($order === false)
            throw new ValidateException($msg ?: '配货订单生成失败');


        $orderId = $order['order_id'];
        if ($orderId) {
            $orderInfo = $order->toArray();
            if (!$orderInfo || !isset($orderInfo['paid'])) {
                throw new ValidateException('支付订单不存在');
            }
            $info = compact('orderId', 'key');
            $coinPaySercice = app()->make(CoinPayServices::class);
            $pay = $coinPaySercice->coinOrderPay($orderInfo, $uid);


            if ($pay['status'] === true) {
                Db::name('agency_application')->where('id', $agency_application_id)->update(['distribution_id' => $order['id']]);

                return $pay;
            } else {
                throw new ValidateException($pay['msg']);
            }
        } else {
            throw new ValidateException('订单生成失败');
        }
    }
}

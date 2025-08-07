<?php


namespace app\controller\store;


use app\services\order\cashier\CashierOrderServices;
use app\services\other\CityAreaServices;
use app\services\other\SystemCityServices;
use crmeb\services\HttpService;
use crmeb\utils\Captcha;

class Test
{

    public function index(CashierOrderServices $services)
    {
        dump($services->mpSort([
            [
                'coupon_price' => '50.00',
                'id' => 1,
            ],
            [
                'coupon_price' => '10.00',
                'id' => 3,
            ],
            [
                'coupon_price' => '100.00',
                'id' => 5,
            ],
            [
                'coupon_price' => '20.00',
                'id' => 2,
            ]
        ], 'coupon_price'));
    }

    public function code()
    {
        return app()->make(Captcha::class)->create();
    }
}

<?php

namespace app\services\agency;

use app\model\agency\AgencyCoin;
use app\model\agency\Agency;
use app\services\BaseServices;
use think\facade\Db;

class AgencyCoinServices extends BaseServices{

    /**
     * 列表
     * @param array $map
     * @param int $page
     * @param int $limit
     */
    public function list($map,$page= 1,$limit = 10){
	$where = [];
	if($map['uid']){
	    $agencyId = Agency::where('uid',$map['uid'])->value('id');
            $where[] = ['agency_id','=',$agencyId];
        }
        if(!is_null($map['trade_type']) && $map['flow'] == ''){
            $where[] = ['trade_type','=',$map['trade_type']];
        }
        if($map['flow'] == 'IN'){
            $where[] = ['trade_type','IN','0,1,3,4'];
        }
        if($map['flow'] == 'OUT'){
            $where[] = ['trade_type','=','2'];
	}
	$list = AgencyCoin::where($where)->order('id','desc')->page($page,$limit)->select();
        $count = AgencyCoin::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 金币充值
     */
    public function add($data){
        $add = new AgencyCoin;
        $data['trade_type'] = 1;
        $add->save($data);
    }

    /**
     * 获取可用余额
     * @param int $agencyId
     */
    public function availableAmount($agencyId){
        $income = AgencyCoin::whereIn('trade_type','0,1,3,4')->where('agency_id',$agencyId)->sum('amount');
	$outcome = AgencyCoin::where('trade_type',2)->where('agency_id',$agencyId)->sum('amount');
	$coin = $income-$outcome;
        return round($coin,2);
    }


    /**
     * 记录支出
     * @param int $agencyId
     * @param string $amount
     * @param string $orderId
     */
    public function disburse($agencyId,$amount,$orderId){
        $data = [
            'agency_id'=>$agencyId,
            'amount'=>$amount,
            'trade_type'=>2,
            'order_id'=>$orderId
        ];
        $add = new AgencyCoin;
        $add->save($data);
    }

    /**
     * 积分记录
     * @param array $map
     */
    public function log($map,$page = 1,$limit = 10){
        $where = [];
        if($map['agency_id']){
            $where[] = ['a.agency_id','=',$map['agency_id']];
        }
        if($map['date_from']){
            $where[] = ['c.add_time','>=',$map['date_from']];
        }
        if($map['date_to']){
            $where[] = ['c.add_time','<=',$map['date_to']];
        }
        $list = Db::name('agency_coin')
                ->alias('a')
                ->field('a.amount,a.trade_type,a.order_id,a.create_time,b.name')
                ->leftjoin('eb_agency b','a.agency_id = b.id')
                ->leftjoin('store_order c','a.order_id = c.id')
                ->where($where)
                ->order('a.create_time','desc')
		->page($page,$limit)
		->select()
                ->toArray();
        $count = Db::name('agency_coin')
                ->alias('a')
                ->field('a.amount,a.trade_type,a.order_id,a.create_time,b.name')
                ->leftjoin('eb_agency b','a.agency_id = b.id')
                ->leftjoin('store_order c','a.order_id = c.id')
                ->where($where)
                ->count();
        
	foreach ($list as $k=>$item) {
            switch ($item['trade_type']) {
                case 0:
                    $list[$k]['type_name'] = '首次投资';
                    break;
                case 1:
                    $list[$k]['type_name'] = '充值入账';
                    break;
                case 2:
                    $list[$k]['type_name'] = '购买出账';
                    break;
                case 3:
                    $list[$k]['type_name'] = '退款冲正';
                    break;
                case 4:
                    $list[$k]['type_name'] = '积分兑换';
                    break;

                default:
                    # code...
                    break;
            }
        }
        return ['list'=>$list,'total'=>$count];

    }
}

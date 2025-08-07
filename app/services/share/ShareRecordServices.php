<?php

namespace app\services\share;

use app\services\BaseServices;
use app\model\agency\Agency;
use app\model\share\ShareRecord;
use think\facade\Db;

class ShareRecordServices extends BaseServices{

    /**
     * 增加记录
     * @param string $orderId
     * @param int $uid
     */
    public function addRecord($orderId,$uid){
        //订单信息
        $orderInfo = Db::name('store_order')->field('id as store_order_id,cart_id,pay_price')->where('order_id',$orderId)->find();
        $cartIds = ltrim($orderInfo['cart_id'],'[');
        $cartIds = rtrim($cartIds,']');
        $cartIds = str_replace('"','',$cartIds);
        $cartInfo = Db::name('store_order_cart_info')->whereIn('cart_id',$cartIds)->column('cart_info');
        // $prductInfo = [];
        $attrInfo = ['share_a'=>0,'share_b'=>0,'share_c'=>0];
        foreach($cartInfo as $item){
            $item = json_decode($item,true);
            // array_push($prductInfo,$item['productInfo']);
            $attrInfo['share_a'] += floatval($item['attrInfo']['share_a']);
            $attrInfo['share_b'] += floatval($item['attrInfo']['share_b']);
            $attrInfo['share_c'] += floatval($item['attrInfo']['share_c']);
        }
        // $prductInfo = $cartInfo['productInfo'];
        // return $prductInfo;
        //商品attr_value的信息
        //$attrInfo = $prductInfo['attrInfo']; //share_a,share_b,share_c  string
        //买家
        $agency = Agency::where('uid',$uid)->find();
        $data = [];
        switch ($agency['level']) {
            // 一级代理都买的，拿全部分润
            case 1:
                $data[] = [
                    'level'=>1,
                    'share_uid'=>$agency['uid'],
                    'share_amount'=>floatval($attrInfo['share_a'])+floatval($attrInfo['share_b'])+floatval($attrInfo['share_c']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                break;
            // 二级代理购买，分给一级和二级
            case 2:
                $data[] = [
                    'level'=>1,
                    'share_uid'=>Agency::where('uid',$agency['uid'])->value('parent_id'),
                    'share_amount'=>floatval($attrInfo['share_a']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                $data[] = [
                    'level'=>2,
                    'share_uid'=>$agency['uid'],
                    'share_amount'=>floatval($attrInfo['share_b'])+floatval($attrInfo['share_c']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                break;
            // 三级代理购买的，分给一级，二级，三级
            case 3:
                $parentId = Agency::where('uid',$agency['uid'])->value('parent_id');
                $grandId = Agency::where('uid',$parentId)->value('parent_id');
                $data[] = [
                    'level'=>1,
                    'share_uid'=>$grandId,
                    'share_amount'=>floatval($attrInfo['share_a']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                $data[] = [
                    'level'=>2,
                    'share_uid'=>$parentId,
                    'share_amount'=>floatval($attrInfo['share_b']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                $data[] = [
                    'level'=>3,
                    'share_uid'=>$agency['uid'],
                    'share_amount'=>floatval($attrInfo['share_c']),
                    'order_id'=>$orderId,
                    'sotre_order_id'=>$orderInfo['store_order_id'],
                    'amount'=>$orderInfo['pay_price']
                ];
                break;
            default:
                # code...
                break;
        }
        $record = new ShareRecord;
        $record->saveAll($data);
    }



    /**
     * 获取列表
     * @param array $map
     */
    public function list($map,$page = 1,$limit = 10){
        $where = [];
        if(!is_null($map['withdraw'])){
            $where[] = ['withdraw','=',$map['withdraw']];
        }
        if(!is_null($map['level'])){
            $where[] = ['level','=',$map['level']];
        }
        if(!is_null($map['order_id'])){
            $where[] = ['order_id','like','%'.$map['order_id'].'%'];
        }
        $list = ShareRecord::where($where)->page($page,$limit)->order('create_time','desc')->select();
        $count = ShareRecord::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }

    /**
     * 个人列表
     * @param array $map
     * @param int $uid
     */
    public function personalList($map = [],$uid,$page = 1, $limit = 10){
        $where = [];
        $where[] = ['share_uid','=',$uid];
        if(!is_null($map['withdraw'])){
            $where[] = ['withdraw','=',$map['withdraw']];
        }
        $list = ShareRecord::where($where)->page($page,$limit)->order('create_time','desc')->select();
        $count = ShareRecord::where($where)->count();
        return ['list'=>$list,'total'=>$count];
    }






}
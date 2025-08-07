<?php

namespace app\services\other;
use app\services\BaseServices;
use think\facade\Db;

class DictValueServices extends BaseServices{


    /**
     * 获取字典列表
     * @param string $name
     */
    public function dictList($name){
        $list =  Db::name('dict_value')
                ->field('label,value')
                ->where('type_id',function($query)use($name){
                    $query->name('dict_type')->where('name',$name)->field('id');
                })->select();
        return ['list'=>$list];
    }
}
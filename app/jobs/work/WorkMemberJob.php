<?php


namespace app\jobs\work;


use app\services\work\WorkMemberServices;
use crmeb\basic\BaseJobs;
use crmeb\traits\QueueTrait;

/**
 * 企业微信成员
 * Class WorkMemberJob
 * @package app\jobs\work
 */
class WorkMemberJob extends BaseJobs
{

    use QueueTrait;

    /**
     * 执行部门同步
     * @param $id
     * @return bool
     */
    public function run($id)
    {
        /** @var WorkMemberServices $make */
        $make = app()->make(WorkMemberServices::class);
        $make->authUpdataMember((int)$id);
        return true;
    }

    /**
     * 保存数据
     * @param $member
     * @return bool
     */
    public function save($member)
    {
        /** @var WorkMemberServices $make */
        $make = app()->make(WorkMemberServices::class);
        return $make->saveMember($member);
    }
}

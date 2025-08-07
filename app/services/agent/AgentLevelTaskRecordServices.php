<?php


namespace app\services\agent;

use app\dao\agent\AgentLevelTaskRecordDao;
use app\services\BaseServices;


/**
 * 分销等级任务完成记录
 * Class AgentLevelTaskRecordServices
 * @package app\services\agent
 * @mixin AgentLevelTaskRecordDao
 */
class AgentLevelTaskRecordServices extends BaseServices
{
    /**
     * AgentLevelTaskRecordServices constructor.
     * @param AgentLevelTaskRecordDao $dao
     */
    public function __construct(AgentLevelTaskRecordDao $dao)
    {
        $this->dao = $dao;
    }
}

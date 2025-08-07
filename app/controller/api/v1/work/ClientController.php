<?php


namespace app\controller\api\v1\work;


use app\services\work\WorkClientServices;

/**
 * 客户
 * Class SidebarController
 * @package app\controller\api\v1\work
 */
class ClientController extends BaseWorkController
{

    /**
     * SidebarController constructor.
     * @param WorkClientServices $services
     */
    public function __construct(WorkClientServices $services)
    {
        parent::__construct();
        $this->service = $services;
    }

    /**
     * @return mixed
     */
    public function getClientInfo()
    {
        return $this->success($this->service->getClientInfo($this->userid, $this->clientInfo));
    }
}

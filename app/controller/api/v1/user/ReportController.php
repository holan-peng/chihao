<?php

namespace app\controller\api\v1\user;

use app\Request;
use app\services\user\ReportServices;
use app\model\agency\Agency;


/**
 * 文章类
 * Class ArticleController
 * @package app\controller\api\publics
 */
class ReportController
{
    protected $services;

    public function __construct(ReportServices $services, Request $request)
    {
        $this->uid = $request->route('uid');
        $this->userAgencyInfo = Agency::where(['uid' => $this->uid, 'status' => 1])->with('user')->find();


        $this->services = $services;
    }

    /**
     * @OA\Get(
     *     tags={"业绩统计"},
     *     path="/api/report/referral/:uid",
     *     description="成功推广数量",
     *     summary="成功推广数量",
     *     @OA\Parameter(name="uid", in="path", @OA\Schema(type="integer"), required=true, description="用户id"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function referral(Request $request)
    {
        if (!$this->userAgencyInfo)
            return app('json')->fail('当前用户不是代理！');

        $referral_num = $this->services->getReferral($this->userAgencyInfo);

        return app('json')->success([

            'uid' => $this->uid, 'referral_num' => $referral_num
        ]);
    }

    /**
     * @OA\Get(
     *     tags={"业绩统计"},
     *     path="/api/report/direct_performance/:uid",
     *     description="直属当月业绩",
     *     summary="直属当月业绩",
     *     @OA\Parameter(name="uid", in="path", @OA\Schema(type="integer"), required=true, description="用户id"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function directPerformance(Request $request)
    {
        if (!$this->userAgencyInfo)
            return app('json')->fail('当前用户不是代理！');

        $direct_performance_amount =   $this->services->getDirectPerformance($this->userAgencyInfo);
        return app('json')->success(['uid' => $this->uid, 'direct_performance_amount' => $direct_performance_amount]);
    }

    /**
     * @OA\Get(
     *     tags={"业绩统计"},
     *     path="/api/report/team_performance/:uid",
     *     description="团队当月业绩",
     *     summary="团队当月业绩",
     *     @OA\Parameter(name="uid", in="path", @OA\Schema(type="integer"), required=true, description="用户 id"),
     *     @OA\Response(response="200", description="successful")
     * )
     */
    public function teamPerformance(Request $request)
    {
        if (!$this->userAgencyInfo)
            return app('json')->fail('当前用户不是代理！');





        $team_performance_amount =   $this->services->getTeamPerformance($this->userAgencyInfo);

        return app('json')->success(['uid' => $this->uid, 'team_performance_amount' => $team_performance_amount]);
    }
}

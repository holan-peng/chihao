<?php


namespace app\http\middleware\api;


use app\Request;
use app\services\user\UserAuthServices;
use crmeb\interfaces\MiddlewareInterface;

/**
 * 客户身份验证中间件
 * Class ClientMiddleware
 * @package app\http\middleware\api
 */
class ClientMiddleware implements MiddlewareInterface
{

    public function handle(Request $request, \Closure $next)
    {
        $userId = trim(ltrim($request->param('userid')));

        if (!$userId) {
            return app('json')->fail('缺少Userid');
        }

        try {
            /** @var UserAuthServices $service */
            $service = app()->make(UserAuthServices::class);
            $authInfo = $service->parseClient($userId);
        } catch (\Throwable $e) {
            return app('json')->fail($e->getMessage());
        }

        $request->macro('clientInfo', function (string $key = null) use ($authInfo) {
            if ($key) {
                return $authInfo[$key] ?? null;
            } else {
                return $authInfo;
            }
        });

        $request->macro('userid', function () use ($userId) {
            return $userId;
        });


        return $next($request);
    }
}

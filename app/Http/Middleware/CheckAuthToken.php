<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\AuthController;

class CheckAuthToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 检查是否有有效的认证cookie
        if (!AuthController::validateAuthToken($request)) {
            // 如果没有有效cookie，重定向到游戏页面
            return redirect()->route('game.page');
        }
        
        return $next($request);
    }
}

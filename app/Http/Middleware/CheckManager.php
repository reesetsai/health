<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 如果使用者已登入，且角色是 manager 或 admin，就放行
        if ($request->user() && in_array($request->user()->role, ['manager', 'admin'])) {
            return $next($request);
        }

        // 否則踢回首頁，並給出錯誤訊息
        return redirect('/')->with('error', '您沒有權限進入後台');
    }
}

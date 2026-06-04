<?php

namespace App\Http\Middleware;

use Closure;

class IpMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // 許可するIPアドレスの配列
        $ip = [
            ['id' => 1, 'name' => 'company', 'ip' => '121.119.165.79'],
            ['id' => 2, 'name' => 'signal', 'ip' => '113.147.236.129'],
            ['id' => 3, 'name' => 'home_kfujita', 'ip' => '219.164.29.67'],
            ['id' => 4, 'name' => 'home_ynozaki', 'ip' => '14.8.138.96'],
            ['id' => 5, 'name' => 'local', 'ip' => '192.168.2.39'],
            ['id' => 6, 'name' => 'local2', 'ip' => '127.0.0.1'],
          ];
        $detect = collect($ip)->contains('ip', $request->ip());

        if (!$detect) {
              abort(403);
              return;
//            return redirect('https://google.com');
        }
        return $next($request);
    }
}

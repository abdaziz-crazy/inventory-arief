<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

class BatasiIpPortal
{
    public function handle(Request $request, Closure $next)
    {
        $daftar = array_values(array_filter(array_map('trim', explode(',', (string) config('kios.portal_allowed_ips')))));

        if ($daftar && ! IpUtils::checkIp((string) $request->ip(), $daftar)) {
            abort(404);
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Wajib2FA
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user
            && in_array($user->role, config('kios.two_factor_roles', []), true)
            && ! $user->hasTwoFactor()
            && ! $request->routeIs('two-factor.*', 'logout', 'sesi.ping')) {
            return redirect()->route('two-factor.index')->withErrors([
                'code' => 'Peran Anda wajib mengaktifkan verifikasi dua langkah sebelum melanjutkan.',
            ]);
        }

        return $next($request);
    }
}
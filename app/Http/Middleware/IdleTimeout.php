<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\Aktivitas;

class IdleTimeout
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $menit    = (int) config('kios.idle_minutes', 15);
            $terakhir = $request->session()->get('last_activity');

            if ($terakhir && (time() - $terakhir) > $menit * 60) {
                Aktivitas::catat('logout_otomatis', 'Logout otomatis karena tidak aktif', Auth::id());
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => "Anda keluar otomatis karena tidak ada aktivitas selama {$menit} menit.",
                ]);
            }

            $request->session()->put('last_activity', time());
        }

        return $next($request);
    }
}
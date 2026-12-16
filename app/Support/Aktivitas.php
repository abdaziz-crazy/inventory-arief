<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Aktivitas
{
    public static function catat(string $aksi, string $deskripsi, ?int $userId = null): void
    {
        try {
            ActivityLog::create([
                'user_id'    => $userId ?? Auth::id(),
                'aksi'       => $aksi,
                'deskripsi'  => Str::limit($deskripsi, 250, ''),
                'ip'         => request()->ip(),
                'user_agent' => Str::limit((string) request()->userAgent(), 250, ''),
            ]);
        } catch (\Throwable $e) {
            report($e); // kegagalan mencatat log tidak boleh membuat aplikasi error
        }
    }
}
<?php

namespace App\Support;

use App\Mail\KodeVerifikasiMail;
use App\Models\TwoFactorCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class EmailOtp
{
    public const BERLAKU_MENIT = 5;
    public const JEDA_DETIK    = 60;
    public const MAKS_SALAH    = 5;

    /** Buat kode baru (kode lama hangus) lalu kirim ke email pengguna. */
    public static function kirim(User $user): void
    {
        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($user, $kode) {
            TwoFactorCode::where('user_id', $user->id)->delete();
            TwoFactorCode::create([
                'user_id'    => $user->id,
                'code_hash'  => self::hash($user->id, $kode),
                'attempts'   => 0,
                'expires_at' => now()->addMinutes(self::BERLAKU_MENIT),
                'sent_at'    => now(),
            ]);
        });

        try {
            Mail::to($user->email)->send(new KodeVerifikasiMail($user->name, $kode, self::BERLAKU_MENIT));
        } catch (\Throwable $e) {
            TwoFactorCode::where('user_id', $user->id)->delete();
            throw $e;
        }
    }

    /** Benar: kode dihapus (sekali pakai). Salah: hitungan naik, dan kode dibatalkan setelah 5 kali. */
    public static function verifikasi(User $user, string $input): bool
    {
        $input = preg_replace('/\s+/', '', $input);
        if (! preg_match('/^\d{6}$/', $input)) {
            return false;
        }

        return DB::transaction(function () use ($user, $input) {
            $rec = TwoFactorCode::where('user_id', $user->id)->latest('id')->lockForUpdate()->first();

            if (! $rec || $rec->expires_at->isPast()) {
                return false;
            }

            if (hash_equals($rec->code_hash, self::hash($user->id, $input))) {
                TwoFactorCode::where('user_id', $user->id)->delete();

                return true;
            }

            if ($rec->attempts + 1 >= self::MAKS_SALAH) {
                $rec->delete();
            } else {
                $rec->increment('attempts');
            }

            return false;
        });
    }

    public static function sisaJeda(User $user): int
    {
        $rec = TwoFactorCode::where('user_id', $user->id)->latest('id')->first();
        if (! $rec) {
            return 0;
        }

        return max(0, self::JEDA_DETIK - (now()->timestamp - $rec->sent_at->timestamp));
    }

    public static function hapus(User $user): void
    {
        TwoFactorCode::where('user_id', $user->id)->delete();
    }

    public static function samarkan(string $email): string
    {
        [$lokal, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($lokal, 0, 2) . str_repeat('*', max(mb_strlen($lokal) - 2, 1)) . '@' . $domain;
    }

    private static function hash(int $userId, string $kode): string
    {
        return hash_hmac('sha256', $userId . '|' . $kode, (string) config('app.key'));
    }
}
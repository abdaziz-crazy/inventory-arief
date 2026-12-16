<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Aktivitas;
use App\Support\EmailOtp;
use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    private const BATAS_WAKTU = 600; // detik untuk menyelesaikan langkah kedua setelah kata sandi benar

    /* ---------- Langkah kedua saat login ---------- */

    public function challenge(Request $request)
    {
        $user = $this->userTantangan($request);
        if (! $user) {
            return redirect()->to($this->halamanLogin($request));
        }

        return view('two-factor.challenge', [
            'login'  => $this->halamanLogin($request),
            'metode' => $user->twoFactorMethod(),
            'email'  => EmailOtp::samarkan($user->email),
            'jeda'   => EmailOtp::sisaJeda($user),
        ]);
    }

    public function verify(Request $request)
    {
        $halaman = $this->halamanLogin($request);
        $user    = $this->userTantangan($request);
        if (! $user) {
            return redirect()->to($halaman)->withErrors(['email' => 'Sesi verifikasi berakhir, silakan login ulang.']);
        }

        $request->validate(['code' => ['required', 'string', 'max:32']]);

        $key = 'tf|' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);
            Aktivitas::catat('login_diblokir', 'Terlalu banyak kode dua langkah salah', $user->id);

            return back()->withErrors(['code' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        if (! $this->kodeValid($user, $request->input('code'))) {
            RateLimiter::hit($key, 300);
            Aktivitas::catat('login_gagal', 'Kode verifikasi dua langkah salah', $user->id);

            return back()->withErrors(['code' => 'Kode salah, kedaluwarsa, atau sudah dipakai.']);
        }

        RateLimiter::clear($key);
        $remember = (bool) $request->session()->get('tf_remember', false);
        $request->session()->forget(['tf_user', 'tf_remember', 'tf_at', 'tf_portal']);

        Auth::login($user, $remember);
        $request->session()->regenerate();
        Aktivitas::catat('login', 'Login berhasil (verifikasi dua langkah)', $user->id);

        return redirect()->intended(route('dashboard'));
    }

    /** Minta kode email baru saat login. */
    public function kirimUlang(Request $request)
    {
        $user = $this->userTantangan($request);
        if (! $user || $user->twoFactorMethod() !== 'email') {
            return redirect()->to($this->halamanLogin($request));
        }

        $sisa = EmailOtp::sisaJeda($user);
        if ($sisa > 0) {
            return back()->withErrors(['code' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
        }

        try {
            EmailOtp::kirim($user);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['code' => 'Email gagal dikirim. Coba lagi, atau pakai kode pemulihan.']);
        }

        return back()->with('success', 'Kode baru telah dikirim ke email Anda.');
    }

    /* ---------- Pengaturan (sudah login) ---------- */

    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $data = [
            'user'       => $user,
            'aktif'      => $user->hasTwoFactor(),
            'wajib'      => $this->wajib($user),
            'metode'     => $user->twoFactorMethod(),
            'emailBoleh' => $this->emailBoleh($user),
            'email'      => EmailOtp::samarkan($user->email),
            'jeda'       => EmailOtp::sisaJeda($user),
        ];

        if (! $user->hasTwoFactor()) {
            $secret = $request->session()->get('tf_setup_secret');
            if (! $secret) {
                $secret = Totp::generateSecret();
                $request->session()->put('tf_setup_secret', $secret);
            }
            $data['secret'] = $secret;
        }

        return view('two-factor.index', $data);
    }

    /** Kirim kode ke email untuk menyiapkan 2FA metode email. */
    public function kirimSetup(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        abort_unless(! $user->hasTwoFactor() && $this->emailBoleh($user), 403);

        $sisa = EmailOtp::sisaJeda($user);
        if ($sisa > 0) {
            return back()->withErrors(['code' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
        }

        try {
            EmailOtp::kirim($user);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['code' => 'Email gagal dikirim. Periksa pengaturan email di server.']);
        }

        return back()->with('success', 'Kode dikirim ke ' . EmailOtp::samarkan($user->email) . '. Masukkan kode di bawah.');
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'code'   => ['required', 'string', 'max:10'],
            'metode' => ['required', 'in:app,email'],
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();
        if ($user->hasTwoFactor()) {
            return redirect()->route('two-factor.index');
        }

        if ($request->input('metode') === 'email') {
            abort_unless($this->emailBoleh($user), 403);

            if (! EmailOtp::verifikasi($user, $request->input('code'))) {
                return back()->withErrors(['code' => 'Kode salah, kedaluwarsa, atau sudah dipakai. Kirim ulang kode jika perlu.']);
            }
            $data = ['two_factor_secret' => null, 'two_factor_last_step' => null, 'two_factor_method' => 'email'];
        } else {
            $secret = $request->session()->get('tf_setup_secret');
            if (! $secret) {
                return redirect()->route('two-factor.index');
            }

            $step = Totp::verify($secret, $request->input('code'));
            if ($step === null) {
                return back()->withErrors(['code' => 'Kode salah. Pastikan jam di HP Anda tepat, lalu coba lagi.']);
            }
            $data = ['two_factor_secret' => $secret, 'two_factor_last_step' => $step, 'two_factor_method' => 'app'];
        }

        $plain = $this->buatKodePemulihan();
        $user->forceFill($data + [
            'two_factor_recovery_codes' => array_map(fn ($c) => Hash::make($c), $plain),
            'two_factor_confirmed_at'   => now(),
        ])->save();

        $request->session()->forget('tf_setup_secret');
        Aktivitas::catat('2fa_aktif', 'Mengaktifkan verifikasi dua langkah (' . $data['two_factor_method'] . ')');

        return redirect()->route('two-factor.index')
            ->with('recovery_codes', $plain)
            ->with('success', 'Verifikasi dua langkah aktif. Simpan kode pemulihan di bawah.');
    }

    public function recovery(Request $request)
    {
        abort_unless($request->user()->hasTwoFactor(), 403);
        $request->validate(['password' => ['required', 'current_password']]);

        $plain = $this->buatKodePemulihan();
        $request->user()->forceFill([
            'two_factor_recovery_codes' => array_map(fn ($c) => Hash::make($c), $plain),
        ])->save();
        Aktivitas::catat('2fa_kode_baru', 'Membuat ulang kode pemulihan');

        return redirect()->route('two-factor.index')->with('recovery_codes', $plain);
    }

    public function disable(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($this->wajib($user)) {
            return back()->withErrors(['password' => 'Peran Anda wajib memakai verifikasi dua langkah.']);
        }
        $request->validate(['password' => ['required', 'current_password']]);

        $user->forceFill([
            'two_factor_secret'         => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'   => null,
            'two_factor_last_step'      => null,
            'two_factor_method'         => null,
        ])->save();
        EmailOtp::hapus($user);
        Aktivitas::catat('2fa_mati', 'Mematikan verifikasi dua langkah');

        return redirect()->route('two-factor.index')->with('success', 'Verifikasi dua langkah dimatikan.');
    }

    /* ---------- Pembantu ---------- */

    private function userTantangan(Request $request): ?User
    {
        $id = $request->session()->get('tf_user');
        $at = (int) $request->session()->get('tf_at', 0);

        if (! $id || (time() - $at) > self::BATAS_WAKTU) {
            $request->session()->forget(['tf_user', 'tf_remember', 'tf_at']);

            return null;
        }

        return User::where('is_active', true)->find($id);
    }

    private function kodeValid(User $user, string $input): bool
    {
        $input = trim($input);
        $enam  = preg_match('/^\d{3}\s?\d{3}$/', $input) === 1;

        // Kode 6 digit dari email: sekali pakai, dicek ke database
        if ($enam && $user->twoFactorMethod() === 'email') {
            return EmailOtp::verifikasi($user, $input);
        }

        // Kode 6 digit dari authenticator: sekali pakai
        if ($enam) {
            $step = Totp::verify((string) $user->two_factor_secret, $input);
            if ($step === null || $step <= (int) $user->two_factor_last_step) {
                return false;
            }
            $user->forceFill(['two_factor_last_step' => $step])->save();

            return true;
        }

        // Kode pemulihan: berlaku untuk kedua metode, sekali pakai
        $codes = $user->two_factor_recovery_codes ?? [];
        foreach ($codes as $i => $hash) {
            if (Hash::check(Str::lower($input), $hash)) {
                unset($codes[$i]);
                $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save();

                return true;
            }
        }

        return false;
    }

    private function halamanLogin(Request $request): string
    {
        return match ($request->session()->get('tf_portal')) {
            'super_admin' => route('login.superadmin'),
            'admin'       => route('login.admin'),
            default       => route('login'),
        };
    }

    private function wajib(User $user): bool
    {
        return in_array($user->role, config('kios.two_factor_roles', []), true);
    }

    private function emailBoleh(User $user): bool
    {
        return in_array($user->role, config('kios.two_factor_email_roles', []), true);
    }

    private function buatKodePemulihan(): array
    {
        return collect(range(1, 8))
            ->map(fn () => Str::lower(Str::random(5)) . '-' . Str::lower(Str::random(5)))
            ->all();
    }
}
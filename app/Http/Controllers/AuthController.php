<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Support\Aktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Support\EmailOtp;


class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $portal = $this->portal($request);

        return view('auth.login', [
            'portal' => $portal,
            'action' => match ($portal) {
                'super_admin' => route('login.superadmin.attempt'),
                'admin'       => route('login.admin.attempt'),
                default       => route('login.attempt'),
            },
        ]);
    }

    private function portal(Request $request): string
    {
        return match (true) {
            $request->routeIs('login.superadmin', 'login.superadmin.attempt') => 'super_admin',
            $request->routeIs('login.admin', 'login.admin.attempt')           => 'admin',
            default                                                           => 'user',
        };
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
            'terms'    => ['accepted'],
        ], [
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan.',
        ]);

        $key = Str::lower($cred['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);
            Aktivitas::catat('login_diblokir', 'Terlalu banyak percobaan login untuk email: ' . $cred['email']);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik."])
                ->onlyInput('email');
        }

        $remember = $request->boolean('remember');
        $portal = $this->portal($request);

        $berhasil = Auth::attempt(
            ['email' => $cred['email'], 'password' => $cred['password'], 'is_active' => true],
            $remember
        );

        // Akun yang benar tapi masuk lewat halaman yang salah diperlakukan sebagai gagal (pesan sama)
        if ($berhasil && Auth::user()->role !== $portal) {
            Auth::logout();
            $berhasil = false;
        }

        if ($berhasil) {
            RateLimiter::clear($key);
            $user = Auth::user();

            // Catat waktu persetujuan pertama kali (juga untuk akun lama dari seeder)
            if (! $user->terms_accepted_at) {
                $user->forceFill(['terms_accepted_at' => now()])->save();
            }

            // Punya 2FA: batalkan login sampai kode dua langkah benar
                       // Punya 2FA: batalkan login sampai kode dua langkah benar
            if ($user->hasTwoFactor()) {
                $gagalKirim = false;

                // Metode email: kirim kode sekarang
                if ($user->twoFactorMethod() === 'email') {
                    try {
                        EmailOtp::kirim($user);
                    } catch (\Throwable $e) {
                        report($e);
                        $gagalKirim = true;
                    }
                }

                Auth::logout();
                $request->session()->put([
                    'tf_user'     => $user->id,
                    'tf_remember' => $remember,
                    'tf_at'       => time(),
                    'tf_portal'   => $portal,
                ]);

                $arah = redirect()->route('two-factor.challenge');

                return $gagalKirim
                    ? $arah->withErrors(['code' => 'Email gagal dikirim. Tekan Kirim ulang kode, atau pakai kode pemulihan.'])
                    : $arah;
            }

            $request->session()->regenerate();
            Aktivitas::catat('login', 'Login berhasil', Auth::id());

            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($key, 60);
        Aktivitas::catat('login_gagal', "Login gagal ({$portal}) untuk email: " . $cred['email']);

        return back()
            ->withErrors(['email' => 'Email atau password salah, atau akun sedang dinonaktifkan.'])
            ->onlyInput('email', 'terms');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Honeypot: kolom ini disembunyikan, manusia tidak akan mengisinya
        if ($request->filled('website')) {
            return redirect()->route('login');
        }

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms'    => ['accepted'],
        ], [
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan untuk mendaftar.',
        ]);

        $user = new User([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role'      => 'user', // pendaftaran publik selalu role User
            'is_active' => true,
        ]);
        $user->forceFill(['terms_accepted_at' => now()])->save();

        Aktivitas::catat('registrasi', "Pendaftaran akun baru: {$user->email}", $user->id);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Aktivitas::catat('logout', 'Logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->boolean('idle')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Anda keluar otomatis karena tidak ada aktivitas.',
            ]);
        }

        return redirect()->route('login');
    }

    public function ping()
    {
        return response()->noContent();
    }
}

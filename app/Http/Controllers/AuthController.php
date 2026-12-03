<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

// UCA00, KF01: Registrasi, Login, Logout, Reset Password, SSO Opsional
class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'role' => 'penyewa',
            'status' => 'aktif',
        ]);

        event(new Registered($user));
        Auth::login($user);$request->session()->put('last_activity_time', now()->timestamp);

        return redirect()->route('penyewa.dashboard')
            ->with('success', 'Registrasi berhasil! Silakan cek email untuk verifikasi akun.');
    }

    public function showLogin()
    {
        $ssoAktif = filled(env('GOOGLE_CLIENT_ID')) && filled(env('GOOGLE_CLIENT_SECRET'));
        return view('auth.login', compact('ssoAktif'));
    }

    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // KN05: Rate limit anti brute-force
        $key = 'login:'.Str::lower($credentials['email']).'\vert{}'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik.",
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials,$request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($key);$user = Auth::user();

        if (! $user->isAktif()) {
            $alasan =$user->alasan_blokir ?: 'Pelanggaran ketentuan layanan.';
            Auth::logout();
            return back()->withErrors([
                'email' => "Akun Anda dinonaktifkan. Alasan: {$alasan}",
            ])->onlyInput('email');
        }

        $request->session()->regenerate();$request->session()->put('last_activity_time', now()->timestamp);

        return $user->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('penyewa.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'Jika email terdaftar, tautan reset password telah dikirim.');
    }
}

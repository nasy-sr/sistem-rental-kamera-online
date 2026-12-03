<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// KF01.h, KN15: Blokir akun nonaktif
class EnsureAccountActiveMiddleware
{
    public function handle(Request $request, Closure$next): Response
    {
        if (Auth::check() && ! Auth::user()->isAktif()) {
            $alasan = Auth::user()->alasan_blokir ?: 'Pelanggaran ketentuan layanan.';
            Auth::logout();
            $request->session()->invalidate();$request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => "Akun Anda dinonaktifkan. Alasan: {$alasan}"]);
        }

        return $next($request);
    }
}

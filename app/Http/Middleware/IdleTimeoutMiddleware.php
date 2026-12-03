<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

// KF01.d, KN12: Idle timeout maksimal 10 menit (auto logout)
class IdleTimeoutMiddleware
{
    public function handle(Request $request, Closure$next): Response
    {
        if (Auth::check()) {
            $timeoutMenit = (int) (DB::table('pengaturan')->where('kunci', 'idle_timeout_menit')->value('nilai') ?? 10);
            $lastActivity =$request->session()->get('last_activity_time');

            if ($lastActivity && (now()->timestamp - $lastActivity) > ($timeoutMenit * 60)) {
                Auth::logout();
                $request->session()->invalidate();$request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => "Sesi berakhir otomatis karena tidak aktif selama {$timeoutMenit} menit. Silakan login kembali."]);
            }

            $request->session()->put('last_activity_time', now()->timestamp);
        }

        return $next($request);
    }
}

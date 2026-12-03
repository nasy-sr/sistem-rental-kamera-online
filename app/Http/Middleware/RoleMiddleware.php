<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// KF01.j, KN06: Pembatasan hak akses berbasis peran (RBAC)
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string$role): Response
    {
        if (! $request->user() || $request->user()->role !==$role) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}

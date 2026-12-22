<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsBlockedUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = ($request->is('siswa/*') || ! auth()->check()) ? 'siswa' : 'web';
        if (Auth::guard($guard)->check() && Auth::guard($guard)->user()->blocked_at !== null) {
            Auth::guard($guard)->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            sweetalert()->error('Akun Anda telah diblokir. Silakan hubungi administrator.');

            return redirect($guard === 'siswa' ? '/siswa/login' : '/login');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsEmailVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $guard = ($request->is('siswa/*') || ! auth()->check()) ? 'siswa' : 'web';
        if (Auth::guard($guard)->user() && Auth::guard($guard)->user()->email_verified_at === null) {
            Auth::guard($guard)->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            sweetalert()->warning('Silahkan Verifikasi email terlebih dahulu! Atau hubungi Admin!');

            return redirect($guard === 'siswa' ? '/siswa/login' : '/login');
        }

        return $next($request);
    }
}

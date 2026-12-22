<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLoggedInSiswa
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('siswa')->check() && ! auth()->check()) {
            return redirect('/siswa/login');
        }

        return $next($request);
    }
}

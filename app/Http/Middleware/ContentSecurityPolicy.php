<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // ponytail: 'unsafe-inline' masih perlu selama 41 view punya <script> inline dan
        // 202 atribut style=. Hapus setelah inline diekstraksi ke file + nonce. Lihat TODO.md.
        $csp = "default-src 'self'; ".
               "script-src 'self' 'unsafe-inline' https://unpkg.com https://cdn.jsdelivr.net https://ajax.googleapis.com; ".
               "style-src 'self' 'unsafe-inline' https://unpkg.com https://cdn.jsdelivr.net https://fonts.googleapis.com; ".
               "img-src 'self' data:; ".
               "font-src 'self' https://unpkg.com https://fonts.gstatic.com; ".
               "connect-src 'self'; ".
               "frame-src 'none'; ".
               "frame-ancestors 'none'; ".
               "object-src 'none'; ".
               "base-uri 'self'; ".
               "form-action 'self';";

        $response->headers->set('Content-Security-Policy', $csp);

        // HSTS hanya efektif di HTTPS; jangan set saat pengembangan lokal.
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}

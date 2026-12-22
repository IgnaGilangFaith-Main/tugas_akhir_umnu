<?php

use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\IsBlockedUser;
use App\Http\Middleware\IsEmailVerified;
use App\Http\Middleware\IsLoggedIn;
use App\Http\Middleware\IsLoggedInSiswa;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tanpa ini $request->isSecure() selalu false di belakang reverse proxy TLS,
        // sehingga HSTS di ContentSecurityPolicy tidak pernah terkirim.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'auth' => IsLoggedIn::class,
            'siswa.auth' => IsLoggedInSiswa::class,
            'verified' => IsEmailVerified::class,
            'blocked' => IsBlockedUser::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        $middleware->web(append: [
            ContentSecurityPolicy::class,
            SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

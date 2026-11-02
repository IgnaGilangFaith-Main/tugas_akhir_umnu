<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Kebijakan password global (dipakai rule 'Password::defaults()').
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower((string) $request->input('email'));

            return [
                // Batas per-IP: menahan brute force dari satu sumber.
                Limit::perMinute(5)->by($request->ip()),
                // Batas per-akun: menahan credential stuffing terdistribusi
                // (banyak IP, satu akun sasaran).
                Limit::perMinute(5)->by($email !== '' ? 'akun:'.$email : 'ip:'.$request->ip()),
            ];
        });

        RateLimiter::for('pendaftaran', function (Request $request) {
            return [
                Limit::perMinute(10)->by($request->ip()),
                Limit::perHour(30)->by($request->ip()),
            ];
        });
    }
}

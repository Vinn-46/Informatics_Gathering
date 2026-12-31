<?php

namespace App\Providers;

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Membuat nama pendek "role" untuk dipakai di route: ->middleware('role:panitia')
        Route::aliasMiddleware('role', EnsureRole::class);

        // Bahasa pilihan pengunjung berlaku di semua halaman web.
        // Cookie-nya hanya berisi "id"/"en", tidak perlu dienkripsi (halaman error juga bisa membacanya)
        Route::pushMiddlewareToGroup('web', SetLocale::class);
        EncryptCookies::except('locale');
    }
}
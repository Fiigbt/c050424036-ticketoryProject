<?php

namespace App\Providers;

use Filament\Auth\Http\Responses\LoginResponse as FilamentLoginResponse;
use Filament\Auth\Http\Responses\LogoutResponse as FilamentLogoutResponse;
use Illuminate\Support\ServiceProvider;
use App\Http\Responses\LoginResponse;
use App\Http\Responses\LogoutResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //  Daftarkan binding manual agar kompatibel di semua versi Laravel
        $this->app->singleton(FilamentLoginResponse::class, LoginResponse::class);
        $this->app->singleton(FilamentLogoutResponse::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

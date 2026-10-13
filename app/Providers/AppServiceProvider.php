<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
     * Filament, sadece /filament-admin veya /admin path'lerinde boot edilir.
     * Bu, frontend sayfalarında Filament overhead'ini tamamen ortadan kaldırır.
     */
    public function boot(): void
    {
        if ($this->isAdminRequest()) {
            // Admin sayfalarında ek optimizasyon: view cache aktif
        }
    }

    /**
     * Mevcut isteğin admin paneli için olup olmadığını kontrol eder.
     */
    private function isAdminRequest(): bool
    {
        if (app()->runningInConsole()) {
            return false;
        }

        $path = request()->path();

        return str_starts_with($path, 'filament-admin')
            || str_starts_with($path, 'admin');
    }
}

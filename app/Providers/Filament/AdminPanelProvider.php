<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('filament-admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                'panels::auth.login.form.before',
                fn (): string => Blade::render('<style>
                    body {
                        background-image: url("/images/instagramResimleri/iku-destek-hediye.jpg");
                        background-size: cover;
                        background-position: center;
                        background-repeat: no-repeat;
                        background-attachment: fixed;
                    }
                    /* Glassmorphism effect for the login box */
                    main {
                        background-color: rgba(15, 23, 42, 0.6) !important;
                        backdrop-filter: blur(20px) saturate(150%);
                        -webkit-backdrop-filter: blur(20px) saturate(150%);
                        border: 1px solid rgba(255, 255, 255, 0.1);
                        border-radius: 1.5rem !important;
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 255, 255, 0.05) !important;
                        position: relative;
                        overflow: hidden;
                    }
                    .fi-simple-main-ctn {
                        background: transparent !important;
                    }
                    /* Internal container transparency */
                    .fi-simple-page {
                        background: transparent !important;
                        box-shadow: none !important;
                        border: none !important;
                    }
                    /* Soft neon inputs */
                    .fi-input-wrapper {
                        background-color: rgba(0, 0, 0, 0.3) !important;
                        border-color: rgba(255,255,255,0.1) !important;
                        border-radius: 0.75rem !important;
                        transition: all 0.3s ease;
                    }
                    .fi-input-wrapper:focus-within {
                        border-color: rgba(167, 139, 250, 0.5) !important;
                        box-shadow: 0 0 20px rgba(167, 139, 250, 0.2) !important;
                    }
                    .fi-input {
                        color: white !important;
                    }
                    /* Gradient Logo Text */
                    .fi-logo {
                        font-size: 2.25rem !important;
                        font-weight: 800 !important;
                        background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        text-shadow: 0px 4px 20px rgba(236, 72, 153, 0.4);
                        letter-spacing: -0.025em;
                        margin-bottom: 0.5rem;
                    }
                    /* Primary Button enhancement */
                    .fi-btn-primary {
                        background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%) !important;
                        border: none !important;
                        box-shadow: 0 4px 15px rgba(217, 70, 239, 0.4) !important;
                        transition: all 0.3s ease !important;
                        border-radius: 0.75rem !important;
                        font-weight: 600 !important;
                        letter-spacing: 0.025em !important;
                    }
                    .fi-btn-primary:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 8px 25px rgba(217, 70, 239, 0.6) !important;
                    }
                </style>')
            );
    }
}

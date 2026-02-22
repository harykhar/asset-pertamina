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
use Filament\Enums\ThemeMode;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->registration()
            ->brandName('IT SANGA SANGA FIELD') 
            ->brandLogo(asset('images/logo-pertamina.png'))
            ->brandLogoHeight('5rem')
            ->favicon(asset('images/favicon-pertamina.png'))
            ->defaultThemeMode(ThemeMode::Dark)
            
            ->renderHook(
                'panels::head.end',
                fn () => new HtmlString('
                    <style>
                        /* Trik Logo Sidebar */
                        .fi-sidebar-header img { display: none !important; }
                        .fi-sidebar-header .fi-logo { display: none !important; }
                        .fi-sidebar-header a::after { 
                            content: "IT SANGA SANGA FIELD"; 
                            font-weight: bold; 
                            font-size: 1.1rem;
                            color: white;
                            white-space: nowrap;
                        }
                        .fi-simple-layout img { display: block !important; margin: 0 auto; }
                    </style>
                '),
            )

            ->colors([
                'primary' => '#E21C11',
                'info' => '#00549B',
                'success' => '#00A651',
                'danger' => Color::Red,
                'gray' => Color::Slate,
            ])
            ->font('Inter')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                /* SUSUNAN WIDGET - URUT DARI ATAS KE BAWAH */
                \App\Filament\Widgets\GreetingWidget::class, // 1. Selamat Datang (Paling Atas)
                \App\Filament\Widgets\StatsOverview::class,   // 2. Kotak Statistik
                \App\Filament\Widgets\AssetCategoryChart::class,
                \App\Filament\Widgets\AssetActivityChart::class,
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
            ]);
    }
}
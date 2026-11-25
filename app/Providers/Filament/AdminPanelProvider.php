<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Session\Middleware\AuthenticateSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            // Identitas toko
            ->brandName('D3 PUR')
            ->brandLogo(asset('images/logo-d3-pur.png'))
            ->brandLogoHeight('7rem')

            ->login(\App\Filament\Pages\Auth\Login::class)

            // Tema warna biru D3 PUR
            ->colors([
                'primary' => [
                    50 => '#eaf3ff',
                    100 => '#d5e7ff',
                    200 => '#b3d4ff',
                    300 => '#82baff',
                    400 => '#4b98ed',
                    500 => '#1766a8',
                    600 => '#104783',
                    700 => '#0c396d',
                    800 => '#08285f',
                    900 => '#061e49',
                    950 => '#03132f',
                ],
                'success' => Color::Green,
                'danger' => Color::Red,
                'info' => Color::Blue,
                'warning' => Color::Amber,
            ])

            // Sidebar gradasi biru untuk seluruh halaman
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => view('filament.components.sidebar-theme')
            )

            // Mendeteksi Resource
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )

            // Mendeteksi halaman
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

            // Halaman Dashboard
            ->pages([
                \App\Filament\Resources\AdminResource\Pages\Dashboard::class,
            ])

            // Widget
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])

            // Middleware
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

<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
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
use App\Filament\Admin\Pages\Dashboard;
use App\Filament\Admin\Widgets\MagangOverview;
use App\Filament\Admin\Widgets\ExportActionsWidget;
use App\Filament\Admin\Widgets\MagangChart;
use App\Filament\Admin\Resources\UserResource;
use App\Filament\Admin\Resources\InternshipRequirementResource;
use App\Filament\Admin\Resources\PendaftaranMagangResource;
use App\Filament\Admin\Resources\PengajuanMagangResource;
use App\Filament\Admin\Resources\PengumumanResource;
use Filament\View\PanelsRenderHook;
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
            ->globalSearch(false)
            ->userMenuItems([
                \Filament\Navigation\MenuItem::make()
                    ->label('Halaman Utama Website')
                    ->url('/')
                    ->icon('heroicon-o-globe-alt')
                    ->openUrlInNewTab(),
            ])
            ->renderHook(
                PanelsRenderHook::USER_MENU_AFTER,
                fn (): HtmlString => new HtmlString('
                    <style>
                        .fi-user-menu-trigger {
                            display: inline-flex !important;
                            align-items: center !important;
                            gap: 0.375rem !important;
                        }
                        .fi-user-menu-trigger::after {
                            content: "";
                            display: inline-block;
                            width: 14px;
                            height: 14px;
                            background-image: url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke-width=\'2.5\' stroke=\'%236B7FA3\'%3E%3Cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'m19.5 8.25-7.5 7.5-7.5-7.5\' /%3E%3C/svg%3E");
                            background-size: contain;
                            background-repeat: no-repeat;
                            background-position: center;
                        }
                    </style>
                ')
            )
            ->colors([
                'primary' => '#03305C',
                'secondary' => '#E8C070',
            ])
            ->resources([
                UserResource::class,
                InternshipRequirementResource::class,
                PendaftaranMagangResource::class,
                PengajuanMagangResource::class,
                PengumumanResource::class,
            ])
            ->navigationGroups([
                NavigationGroup::make('Dashboard')
                    ->collapsible(false),
                NavigationGroup::make('Manajemen Magang')
                    ->collapsible(false)
                    ->collapsed(false),
                NavigationGroup::make('Pengajuan Magang')
                    ->collapsible(false)
                    ->collapsed(false),
                NavigationGroup::make('Pengumuman')
                    ->collapsible(false),
                NavigationGroup::make('Manajemen Pengguna')
                    ->collapsible(false),
                NavigationGroup::make('Pengaturan')
                    ->collapsible(false),
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->widgets([
                MagangOverview::class,
                ExportActionsWidget::class,
                MagangChart::class,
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
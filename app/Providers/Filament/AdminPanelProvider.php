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
use App\Filament\Admin\Widgets\MagangOverview;
use App\Filament\Admin\Resources\InternshipRequirementResource;
use App\Filament\Admin\Resources\PendaftaranMagangResource;
use App\Filament\Admin\Resources\UserResource;
use App\Filament\Admin\Resources\PengajuanMagangResource;
use App\Filament\Admin\Resources\PengumumanResource;
use App\Filament\Admin\Widgets\ExportActionsWidget;
use App\Filament\Admin\Widgets\MagangChart;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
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
                Pages\Dashboard::class,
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
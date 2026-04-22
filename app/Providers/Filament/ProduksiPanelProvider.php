<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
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
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ProduksiPanelProvider extends PanelProvider
{
  public function panel(Panel $panel): Panel
  {
    return $panel
      ->id('produksi')
      ->path('produksi')
      ->login()
      ->colors([
        'primary' => Color::Orange,
      ])
      ->resources([
        \App\Filament\Resources\RecipeResource::class,
        \App\Filament\Resources\ProductionResource::class,
        \App\Filament\Resources\IngredientResource::class,
      ])
      ->pages([
        \App\Filament\Pages\ProduksiHome::class,
      ])
      ->widgets([
        \App\Filament\Widgets\StaffProductionOverview::class,
        \App\Filament\Widgets\LowStockIngredientsWidget::class,
        Widgets\AccountWidget::class,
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
        \App\Http\Middleware\RoleRedirect::class,
      ])
      ->authGuard('web');
  }
}

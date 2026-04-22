<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class KasirPanelProvider extends PanelProvider
{
  public function panel(Panel $panel): Panel
  {
    return $panel
      ->id('kasir')
      ->path('kasir')
      ->login()
      ->default() // Set sebagai default panel untuk kasir
      ->sidebarCollapsibleOnDesktop(false) // Disable sidebar collapse
      ->sidebarFullyCollapsibleOnDesktop(false) // Ensure sidebar tidak muncul
      ->topNavigation(false) // Disable top navigation
      ->navigationGroups([]) // No navigation groups
      ->colors([
        'primary' => Color::Emerald,
      ])
      ->pages([
        \App\Filament\Pages\KasirPOS::class,
        \App\Filament\Pages\KasirHistory::class,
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
      ->authGuard('web')
      ->brandName('BakerySys - POS')
      ->favicon(asset('favicon.svg'));
  }
}

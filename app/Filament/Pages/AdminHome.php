<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class AdminHome extends Page
{
  protected static ?string $navigationIcon = 'heroicon-o-home';
  protected static ?string $navigationLabel = 'Dashboard Admin';
  protected static ?string $title = 'Dashboard Administrator';
  protected static string $routePath = 'admin-home';

  protected static string $view = 'filament.pages.admin-home';

  public static function shouldRegisterNavigation(): bool
  {
    return auth()->user()?->isAdmin();
  }

  // Tampilkan widgets di halaman admin
  protected function getHeaderWidgets(): array
  {
    return [
      \App\Filament\Widgets\StatsOverview::class,
      \App\Filament\Widgets\LowStockTable::class,
    ];
  }
}

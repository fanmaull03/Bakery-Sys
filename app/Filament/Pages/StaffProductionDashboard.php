<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class StaffProductionDashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'Dashboard Produksi';

    protected static ?int $navigationSort = -2;

    public static function canAccess(): bool
    {
        return auth()->user()?->isStaffProduksi() ?? false;
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StaffProductionOverview::class,
            \App\Filament\Widgets\LowStockIngredientsWidget::class,
        ];
    }

    public function getColumns(): int | array
    {
        return 12;
    }
}

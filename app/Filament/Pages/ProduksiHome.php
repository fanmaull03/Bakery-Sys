<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard;
use App\Models\User;

class ProduksiHome extends Dashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Dashboard Produksi';
    protected static ?string $title = 'Dashboard Produksi';
    protected static ?int $navigationSort = -1;
    // Jadikan halaman dashboard produksi sebagai root panel dengan path 'dashboard'
    protected static string $routePath = 'dashboard';

    public static function shouldRegisterNavigation(): bool
    {
        /** @var User|null $u */
        $u = \Illuminate\Support\Facades\Auth::user();
        return $u instanceof User && ($u->isAdmin() || $u->isStaffProduksi());
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\StaffProductionOverview::class,
            \App\Filament\Widgets\LowStockIngredientsWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 12;
    }
}

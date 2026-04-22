<?php

namespace App\Filament\Widgets;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Production;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StaffProductionOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Hanya untuk Staff Produksi
    public static function canView(): bool
    {
        return auth()->user()?->isStaffProduksi() ?? false;
    }

    protected function getStats(): array
    {
        $lowStockCount = Ingredient::whereRaw('current_stock <= min_stock_alert')->count();
        $totalIngredients = Ingredient::count();

        $todayProduction = Production::whereDate('production_date', today())
            ->where('status', 'completed')
            ->sum('qty_produced');

        $pendingProduction = Production::whereIn('status', ['planning', 'in_progress'])
            ->count();

        $productsWithRecipes = Product::has('recipe')->count();

        return [
            Stat::make('Bahan Stok Minim', $lowStockCount)
                ->description('dari ' . $totalIngredients . ' total bahan')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success')
                ->chart($lowStockCount > 0 ? [7, 3, 4, 5, 6, 3, 5, 3] : null),

            Stat::make('Produksi Hari Ini', number_format($todayProduction, 0) . ' unit')
                ->description('Total produk yang selesai diproduksi hari ini')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Produksi Pending', $pendingProduction)
                ->description('Rencana produksi yang belum selesai')
                ->descriptionIcon('heroicon-o-clock')
                ->color($pendingProduction > 0 ? 'warning' : 'gray'),

            Stat::make('Produk dengan Resep', $productsWithRecipes)
                ->description('Produk yang siap diproduksi')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('info'),
        ];
    }
}

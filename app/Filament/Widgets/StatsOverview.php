<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Sale;
use App\Models\Production;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class StatsOverview extends BaseWidget
{
    // Hanya admin yang bisa lihat
    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        // Penjualan hari ini
        $todaySales = Sale::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_amount');

        $todaySalesCount = Sale::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        // Revenue bulan ini
        $monthRevenue = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Produksi bulan ini
        $monthProduction = Production::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('qty_produced');

        // Stok rendah (bahan baku)
        $lowStockCount = Ingredient::whereColumn('current_stock', '<=', 'min_stock_alert')
            ->count();

        // Produk habis
        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        return [
            Stat::make('Penjualan Hari Ini', 'Rp ' . number_format($todaySales, 0, ',', '.'))
                ->description($todaySalesCount . ' transaksi')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('Revenue Bulan Ini', 'Rp ' . number_format($monthRevenue, 0, ',', '.'))
                ->description(now()->format('F Y'))
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('primary')
                ->chart([10, 15, 8, 20, 18, 25, 30]),

            Stat::make('Produksi Bulan Ini', number_format($monthProduction, 0, ',', '.') . ' pcs')
                ->description(now()->format('F Y'))
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('warning')
                ->chart([5, 10, 15, 12, 8, 20, 18]),

            Stat::make('Stok Rendah', $lowStockCount . ' bahan baku')
                ->description($outOfStockProducts . ' produk habis')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockCount > 0 ? 'danger' : 'success')
                ->url(route('filament.admin.resources.ingredients.index')),
        ];
    }
}

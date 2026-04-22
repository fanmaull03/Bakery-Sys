<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;

// Jika memakai Fortify/Breeze bisa binding LoginResponse. Jika tidak, kita gunakan Filament hook.
use Filament\Facades\Filament;

// Models & Observers
use App\Models\Production;
use App\Models\Sale;
use App\Observers\ProductionObserver;
use App\Observers\SaleObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Model Observers untuk Auto-Deduct Stok
        Production::observe(ProductionObserver::class);
        Sale::observe(SaleObserver::class);

        // Hook saat Filament di-serve bisa dipakai untuk logic tambahan nanti.
        Filament::serving(function () {
            // Tidak melakukan apa-apa sekarang.
        });
    }
}


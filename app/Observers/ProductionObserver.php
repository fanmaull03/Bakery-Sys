<?php

namespace App\Observers;

use App\Models\Production;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductionObserver
{
    /**
     * Handle the Production "updated" event.
     * Auto-deduct bahan baku dan tambah stok produk jadi saat status = completed
     */
    public function updated(Production $production): void
    {
        // Cek apakah status berubah menjadi 'completed'
        if ($production->isDirty('status') && $production->status === 'completed') {
            DB::transaction(function () use ($production) {
                $product = $production->product;
                $recipe = $product->recipe;

                if (!$recipe) {
                    Log::warning("Production #{$production->id}: Produk tidak memiliki resep");
                    return;
                }

                // Hitung multiplier berdasarkan qty_produced atau qty_planned
                $actualQty = $production->qty_produced ?? $production->qty_planned;
                $multiplier = $actualQty / $recipe->yield_qty;

                // STEP 1: Kurangi stok bahan baku
                foreach ($recipe->recipeItems as $item) {
                    $qtyNeeded = $item->quantity * $multiplier;

                    // Reduce ingredient stock
                    $item->ingredient->reduceStock(
                        $qtyNeeded,
                        "Produksi {$product->name} - Batch: {$production->batch_code}",
                        $production->user,
                        $production
                    );

                    // Catat pemakaian bahan ke production_recipe_usages
                    $production->productionRecipeUsages()->create([
                        'ingredient_id' => $item->ingredient_id,
                        'qty_used' => $qtyNeeded,
                    ]);
                }

                // STEP 2: Tambah stok produk jadi
                $product->addStock(
                    $actualQty,
                    "Hasil Produksi - Batch: {$production->batch_code}",
                    $production->user,
                    $production
                );

                Log::info("Production #{$production->id} completed: {$actualQty} {$product->name} produced");
            });
        }
    }

    /**
     * Handle the Production "deleting" event.
     * Rollback stok jika produksi yang sudah completed dihapus
     */
    public function deleting(Production $production): void
    {
        if ($production->status === 'completed') {
            DB::transaction(function () use ($production) {
                $product = $production->product;
                $actualQty = $production->qty_produced ?? $production->qty_planned;

                // Rollback: kurangi stok produk jadi
                if ($product->stock >= $actualQty) {
                    $product->reduceStock(
                        $actualQty,
                        "Rollback Produksi Dihapus - Batch: {$production->batch_code}",
                        auth()->user(),
                        $production
                    );
                }

                // Rollback: kembalikan stok bahan baku
                foreach ($production->productionRecipeUsages as $usage) {
                    $usage->ingredient->addStock(
                        $usage->qty_used,
                        "Rollback Produksi Dihapus - Batch: {$production->batch_code}",
                        auth()->user(),
                        $production
                    );
                }

                Log::warning("Production #{$production->id} deleted and rolled back");
            });
        }
    }

    /**
     * Handle the Production "deleted" event.
     */
    public function deleted(Production $production): void
    {
        //
    }

    /**
     * Handle the Production "restored" event.
     */
    public function restored(Production $production): void
    {
        //
    }

    /**
     * Handle the Production "force deleted" event.
     */
    public function forceDeleted(Production $production): void
    {
        //
    }
}

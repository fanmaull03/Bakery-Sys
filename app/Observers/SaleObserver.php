<?php

namespace App\Observers;

use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaleObserver
{
    /**
     * Handle the Sale "created" event.
     * Auto-deduct stok produk saat penjualan status = completed
     */
    public function created(Sale $sale): void
    {
        if ($sale->status === 'completed') {
            DB::transaction(function () use ($sale) {
                foreach ($sale->saleItems as $item) {
                    $product = $item->product;

                    // Validasi stok
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock}, Dibutuhkan: {$item->quantity}");
                    }

                    // Kurangi stok produk
                    $product->reduceStock(
                        $item->quantity,
                        "Penjualan {$sale->transaction_code}",
                        $sale->user,
                        $sale
                    );
                }

                Log::info("Sale #{$sale->id} ({$sale->transaction_code}) completed: Rp " . number_format($sale->total_amount, 0));
            });
        }
    }

    /**
     * Handle the Sale "updated" event.
     * Auto-deduct stok jika status berubah menjadi completed
     */
    public function updated(Sale $sale): void
    {
        // Cek apakah status berubah menjadi 'completed'
        if ($sale->isDirty('status') && $sale->status === 'completed') {
            DB::transaction(function () use ($sale) {
                foreach ($sale->saleItems as $item) {
                    $product = $item->product;

                    // Validasi stok
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock}, Dibutuhkan: {$item->quantity}");
                    }

                    // Kurangi stok produk
                    $product->reduceStock(
                        $item->quantity,
                        "Penjualan {$sale->transaction_code}",
                        $sale->user,
                        $sale
                    );
                }

                Log::info("Sale #{$sale->id} status changed to completed");
            });
        }

        // Rollback jika status berubah dari completed ke canceled
        if ($sale->isDirty('status') && $sale->getOriginal('status') === 'completed' && $sale->status === 'canceled') {
            DB::transaction(function () use ($sale) {
                foreach ($sale->saleItems as $item) {
                    $product = $item->product;

                    // Kembalikan stok produk
                    $product->addStock(
                        $item->quantity,
                        "Rollback Penjualan Dibatalkan {$sale->transaction_code}",
                        auth()->user(),
                        $sale
                    );
                }

                Log::warning("Sale #{$sale->id} canceled and rolled back");
            });
        }
    }

    /**
     * Handle the Sale "deleting" event.
     * Rollback stok jika penjualan completed dihapus
     */
    public function deleting(Sale $sale): void
    {
        if ($sale->status === 'completed') {
            DB::transaction(function () use ($sale) {
                foreach ($sale->saleItems as $item) {
                    $product = $item->product;

                    // Kembalikan stok produk
                    $product->addStock(
                        $item->quantity,
                        "Rollback Penjualan Dihapus {$sale->transaction_code}",
                        auth()->user(),
                        $sale
                    );
                }

                Log::warning("Sale #{$sale->id} deleted and rolled back");
            });
        }
    }

    /**
     * Handle the Sale "deleted" event.
     */
    public function deleted(Sale $sale): void
    {
        //
    }

    /**
     * Handle the Sale "restored" event.
     */
    public function restored(Sale $sale): void
    {
        //
    }

    /**
     * Handle the Sale "force deleted" event.
     */
    public function forceDeleted(Sale $sale): void
    {
        //
    }
}

<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class CreateProduction extends CreateRecord
{
    protected static string $resource = ProductionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Produksi Berhasil Dibuat')
            ->body('Data produksi telah disimpan dengan sukses.');
    }

    protected function handleRecordCreation(array $data): Model
    {
        try {
            // Validasi stok bahan
            $product = Product::with('recipe.recipeItems.ingredient')->find($data['product_id']);

            if ($product && $product->recipe) {
                $validation = $product->recipe->canProduce($data['qty_planned']);

                if (!$validation['can_produce']) {
                    $missing = collect($validation['missing_ingredients'])
                        ->map(function ($item) use ($product) {
                            $ingredient = $product->recipe->recipeItems
                                ->where('ingredient_id', $item['ingredient_id'])
                                ->first()?->ingredient;

                            return "{$item['ingredient']}: Kurang {$item['shortage']} {$ingredient?->unit}";
                        })
                        ->join(', ');

                    Notification::make()
                        ->danger()
                        ->title('Stok Bahan Tidak Cukup')
                        ->body($missing)
                        ->persistent()
                        ->send();

                    throw new \Exception('Stok tidak mencukupi');
                }
            }

            $record = static::getModel()::create($data);

            return $record;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('Terjadi Kesalahan')
                ->body('Gagal menyimpan produksi: ' . $e->getMessage())
                ->persistent()
                ->send();

            throw $e;
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validasi data sebelum create
        if (!isset($data['product_id']) || empty($data['product_id'])) {
            Notification::make()
                ->danger()
                ->title('Data Tidak Lengkap')
                ->body('Produk harus dipilih.')
                ->persistent()
                ->send();

            $this->halt();
        }

        if (!isset($data['qty_planned']) || $data['qty_planned'] < 1) {
            Notification::make()
                ->danger()
                ->title('Data Tidak Valid')
                ->body('Jumlah yang direncanakan minimal 1 pcs.')
                ->persistent()
                ->send();

            $this->halt();
        }

        if (!isset($data['production_date']) || empty($data['production_date'])) {
            Notification::make()
                ->danger()
                ->title('Data Tidak Lengkap')
                ->body('Tanggal produksi harus diisi.')
                ->persistent()
                ->send();

            $this->halt();
        }

        return $data;
    }
}

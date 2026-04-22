<?php

namespace App\Filament\Resources\RecipeResource\Pages;

use App\Filament\Resources\RecipeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class CreateRecipe extends CreateRecord
{
    protected static string $resource = RecipeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Resep Berhasil Dibuat')
            ->body('Data resep telah disimpan dengan sukses.');
    }

    protected function handleRecordCreation(array $data): Model
    {
        try {
            // Validasi tambahan
            if (isset($data['recipeItems']) && count($data['recipeItems']) === 0) {
                Notification::make()
                    ->danger()
                    ->title('Gagal Menyimpan Resep')
                    ->body('Resep harus memiliki minimal 1 bahan baku.')
                    ->persistent()
                    ->send();

                $this->halt();
            }

            $record = static::getModel()::create($data);

            return $record;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('Terjadi Kesalahan')
                ->body('Gagal menyimpan resep: ' . $e->getMessage())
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

        if (!isset($data['yield_qty']) || $data['yield_qty'] < 1) {
            Notification::make()
                ->danger()
                ->title('Data Tidak Valid')
                ->body('Hasil produksi minimal 1 pcs.')
                ->persistent()
                ->send();

            $this->halt();
        }

        return $data;
    }
}

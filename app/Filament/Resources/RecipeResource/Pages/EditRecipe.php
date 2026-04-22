<?php

namespace App\Filament\Resources\RecipeResource\Pages;

use App\Filament\Resources\RecipeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class EditRecipe extends EditRecord
{
    protected static string $resource = RecipeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Resep Berhasil Diperbarui')
            ->body('Perubahan data resep telah disimpan.');
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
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

            $record->update($data);

            return $record;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('Terjadi Kesalahan')
                ->body('Gagal memperbarui resep: ' . $e->getMessage())
                ->persistent()
                ->send();

            throw $e;
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Validasi data sebelum save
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

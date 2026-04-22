<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class EditProduction extends EditRecord
{
    protected static string $resource = ProductionResource::class;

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
            ->title('Produksi Berhasil Diperbarui')
            ->body('Perubahan data produksi telah disimpan.');
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            $record->update($data);

            return $record;
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('Terjadi Kesalahan')
                ->body('Gagal memperbarui produksi: ' . $e->getMessage())
                ->persistent()
                ->send();

            throw $e;
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Validasi data sebelum save
        if (!isset($data['qty_planned']) || $data['qty_planned'] < 1) {
            Notification::make()
                ->danger()
                ->title('Data Tidak Valid')
                ->body('Jumlah yang direncanakan minimal 1 pcs.')
                ->persistent()
                ->send();

            $this->halt();
        }

        return $data;
    }
}

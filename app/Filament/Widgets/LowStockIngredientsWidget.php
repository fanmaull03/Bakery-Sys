<?php

namespace App\Filament\Widgets;

use App\Models\Ingredient;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockIngredientsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    // Hanya untuk Staff Produksi
    public static function canView(): bool
    {
        return auth()->user()?->isStaffProduksi() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('⚠️ Peringatan: Bahan Baku Stok Minim')
            ->description('Berikut adalah daftar bahan baku yang stoknya berada di bawah batas minimum')
            ->query(
                Ingredient::query()
                    ->whereRaw('current_stock <= min_stock_alert')
                    ->orderBy('current_stock', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Stok Saat Ini')
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 2) . ' ' . $record->unit)
                    ->color('danger')
                    ->weight('bold')
                    ->icon('heroicon-o-exclamation-triangle'),

                Tables\Columns\TextColumn::make('min_stock_alert')
                    ->label('Batas Minimum')
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 0) . ' ' . $record->unit),

                Tables\Columns\TextColumn::make('difference')
                    ->label('Kekurangan')
                    ->getStateUsing(fn ($record) => max(0, $record->min_stock_alert - $record->current_stock))
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 2) . ' ' . $record->unit)
                    ->color('warning')
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->getStateUsing(fn () => 'Perlu Restock')
                    ->badge()
                    ->color('danger'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat Detail')
                    ->url(fn (Ingredient $record): string => route('filament.admin.resources.staff-ingredients.view', $record))
                    ->icon('heroicon-o-eye'),
            ])
            ->emptyStateHeading('Semua stok bahan baku mencukupi! 🎉')
            ->emptyStateDescription('Tidak ada bahan baku yang berada di bawah batas minimum.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}

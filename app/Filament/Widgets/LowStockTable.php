<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Ingredient;

class LowStockTable extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    // Hanya admin yang bisa lihat
    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('🚨 Peringatan Stok Rendah - Bahan Baku')
            ->description('Bahan baku yang memerlukan restok segera')
            ->query(
                Ingredient::query()
                    ->whereColumn('current_stock', '<=', 'min_stock_alert')
                    ->orderBy('current_stock', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->icon('heroicon-o-exclamation-triangle')
                    ->iconColor('danger')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Stok Saat Ini')
                    ->badge()
                    ->color('danger')
                    ->formatStateUsing(fn($state, $record) => number_format($state, 2) . ' ' . $record->unit),

                Tables\Columns\TextColumn::make('min_stock_alert')
                    ->label('Batas Minimum')
                    ->formatStateUsing(fn($state, $record) => number_format($state, 2) . ' ' . $record->unit)
                    ->color('warning'),

                Tables\Columns\TextColumn::make('cost_per_unit')
                    ->label('Harga/Unit')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('estimated_cost')
                    ->label('Estimasi Biaya Restok')
                    ->money('IDR')
                    ->getStateUsing(function ($record) {
                        $needed = $record->min_stock_alert - $record->current_stock;
                        return max(0, $needed * $record->cost_per_unit * 2); // 2x dari minimum
                    })
                    ->color('primary'),
            ])
            ->actions([
                Tables\Actions\Action::make('restock')
                    ->label('Tambah Stok')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->url(fn(Ingredient $record): string => route('filament.admin.resources.ingredients.edit', $record))
            ])
            ->emptyStateHeading('Semua stok aman!')
            ->emptyStateDescription('Tidak ada bahan baku yang perlu direstock.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}

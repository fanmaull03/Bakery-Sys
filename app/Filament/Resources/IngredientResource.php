<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IngredientResource\Pages;
use App\Filament\Resources\IngredientResource\RelationManagers;
use App\Models\Ingredient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IngredientResource extends Resource
{
    protected static ?string $model = Ingredient::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Produksi';

    protected static ?string $navigationLabel = 'Stok Bahan Baku';

    protected static ?int $navigationSort = 3;

    // Hanya untuk panel produksi (READ ONLY untuk Staff Produksi)
    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && $user->isStaffProduksi();
    }

    // Staff Produksi tidak bisa Create
    public static function canCreate(): bool
    {
        return false;
    }

    // Staff Produksi tidak bisa Edit
    public static function canEdit($record): bool
    {
        return false;
    }

    // Staff Produksi tidak bisa Delete
    public static function canDelete($record): bool
    {
        return false;
    }

    // Badge count untuk low stock
    public static function getNavigationBadge(): ?string
    {
        $lowStockCount = Ingredient::whereColumn('current_stock', '<=', 'min_stock_alert')->count();
        return $lowStockCount > 0 ? (string) $lowStockCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Bahan Baku')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Bahan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('contoh: Tepung Terigu'),

                        Forms\Components\Select::make('unit')
                            ->label('Satuan')
                            ->required()
                            ->options([
                                'kg' => 'Kilogram (kg)',
                                'gram' => 'Gram (g)',
                                'liter' => 'Liter (L)',
                                'ml' => 'Mililiter (ml)',
                                'pcs' => 'Pieces (pcs)',
                                'pack' => 'Pack',
                                'sachet' => 'Sachet',
                            ])
                            ->searchable()
                            ->native(false),
                    ])->columns(2),

                Forms\Components\Section::make('Stok & Harga')
                    ->schema([
                        Forms\Components\TextInput::make('current_stock')
                            ->label('Stok Saat Ini')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->suffix(fn($get) => $get('unit') ?? '')
                            ->minValue(0)
                            ->step(0.01),

                        Forms\Components\TextInput::make('cost_per_unit')
                            ->label('Harga per Satuan')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(0.01),

                        Forms\Components\TextInput::make('min_stock_alert')
                            ->label('Batas Minimum Stok')
                            ->required()
                            ->numeric()
                            ->default(10)
                            ->suffix(fn($get) => $get('unit') ?? '')
                            ->helperText('Sistem akan memberikan peringatan jika stok di bawah nilai ini')
                            ->minValue(0),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan')
                    ->badge()
                    ->searchable(),

                Tables\Columns\TextColumn::make('current_stock')
                    ->label('Stok Saat Ini')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->suffix(fn($record) => ' ' . $record->unit)
                    ->color(fn($record) => $record->isLowStock() ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('cost_per_unit')
                    ->label('Harga/Unit')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('min_stock_alert')
                    ->label('Min. Stok')
                    ->numeric()
                    ->suffix(fn($record) => ' ' . $record->unit)
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_low_stock')
                    ->label('Status Stok')
                    ->boolean()
                    ->getStateUsing(fn($record) => !$record->isLowStock())
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-exclamation-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('low_stock')
                    ->label('Stok Menipis')
                    ->query(fn(Builder $query) => $query->lowStock())
                    ->toggle(),

                Tables\Filters\SelectFilter::make('unit')
                    ->label('Satuan')
                    ->options([
                        'kg' => 'Kilogram',
                        'gram' => 'Gram',
                        'liter' => 'Liter',
                        'ml' => 'Mililiter',
                        'pcs' => 'Pieces',
                        'pack' => 'Pack',
                        'sachet' => 'Sachet',
                    ]),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('addStock')
                        ->label('Tambah Stok')
                        ->icon('heroicon-o-plus-circle')
                        ->color('success')
                        ->form([
                            Forms\Components\TextInput::make('quantity')
                                ->label('Jumlah')
                                ->required()
                                ->numeric()
                                ->minValue(0.01),
                            Forms\Components\Textarea::make('description')
                                ->label('Keterangan')
                                ->required()
                                ->placeholder('contoh: Pembelian dari Supplier ABC'),
                        ])
                        ->action(function (Ingredient $record, array $data) {
                            $record->addStock(
                                $data['quantity'],
                                $data['description'],
                                auth()->user()
                            );

                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Stok berhasil ditambahkan')
                                ->body("Stok {$record->name} bertambah {$data['quantity']} {$record->unit}")
                                ->send();
                        }),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIngredients::route('/'),
            'create' => Pages\CreateIngredient::route('/create'),
            'edit' => Pages\EditIngredient::route('/{record}/edit'),
        ];
    }
}

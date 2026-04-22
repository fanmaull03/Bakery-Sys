<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductionResource\Pages;
use App\Filament\Resources\ProductionResource\RelationManagers;
use App\Models\Production;
use App\Models\Product;
use App\Models\Recipe;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;

class ProductionResource extends Resource
{
    protected static ?string $model = Production::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Produksi';

    protected static ?string $navigationLabel = 'Produksi';

    protected static ?int $navigationSort = 2;

    // Hanya untuk panel produksi
    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user && $user->isStaffProduksi();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produksi')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('Produk yang Diproduksi')
                            ->options(Product::whereHas('recipe')->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                if ($state) {
                                    $product = Product::with('recipe.recipeItems.ingredient')->find($state);
                                    if ($product && $product->recipe) {
                                        // Show ingredients availability
                                        $qtyPlanned = $get('qty_planned') ?? 1;
                                        $validation = $product->recipe->canProduce($qtyPlanned);

                                        if (!$validation['can_produce']) {
                                            $missing = collect($validation['missing_ingredients'])
                                                ->map(fn($item) => "{$item['ingredient']}: Kurang {$item['shortage']} {$product->recipe->recipeItems->where('ingredient_id', $item['ingredient'])->first()->ingredient->unit}")
                                                ->join(', ');

                                            $set('validation_message', 'STOK TIDAK CUKUP: ' . $missing);
                                        } else {
                                            $set('validation_message', 'Stok bahan mencukupi ✓');
                                        }
                                    }
                                }
                            })
                            ->helperText('Hanya produk yang memiliki resep yang ditampilkan'),

                        Forms\Components\DatePicker::make('production_date')
                            ->label('Tanggal Produksi')
                            ->required()
                            ->default(now())
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->maxDate(now()->addDays(7)),

                        Forms\Components\TextInput::make('qty_planned')
                            ->label('Jumlah yang Direncanakan')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->suffix('pcs')
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                $productId = $get('product_id');
                                if ($productId && $state) {
                                    $product = Product::with('recipe.recipeItems.ingredient')->find($productId);
                                    if ($product && $product->recipe) {
                                        $validation = $product->recipe->canProduce($state);

                                        if (!$validation['can_produce']) {
                                            $missing = collect($validation['missing_ingredients'])
                                                ->map(fn($item) => "{$item['ingredient']}: Kurang {$item['shortage']}")
                                                ->join(', ');

                                            $set('validation_message', '⚠️ STOK TIDAK CUKUP: ' . $missing);
                                        } else {
                                            $set('validation_message', '✓ Stok bahan mencukupi');
                                        }
                                    }
                                }
                            })
                            ->rules([
                                'required',
                                'numeric',
                                'min:1',
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        if (!is_numeric($value)) {
                                            $fail('Jumlah yang direncanakan harus berupa angka yang valid.');
                                        }
                                        if ($value < 1) {
                                            $fail('Jumlah yang direncanakan minimal 1 pcs.');
                                        }
                                    };
                                },
                            ]),

                        Forms\Components\Placeholder::make('validation_message')
                            ->label('Status Validasi')
                            ->content(fn($get) => $get('validation_message') ?? '-'),

                        Forms\Components\Hidden::make('user_id')
                            ->default(auth()->id()),

                        Forms\Components\TextInput::make('batch_code')
                            ->label('Kode Batch')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Auto-generate saat disimpan'),
                    ])->columns(2),

                Forms\Components\Section::make('Hasil Produksi')
                    ->schema([
                        Forms\Components\TextInput::make('qty_produced')
                            ->label('Jumlah yang Dihasilkan (Aktual)')
                            ->numeric()
                            ->suffix('pcs')
                            ->minValue(0)
                            ->helperText('Isi setelah produksi selesai. Bisa berbeda dengan rencana jika ada yang gagal.')
                            ->rules([
                                'nullable',
                                'numeric',
                                'min:0',
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        if ($value !== null && $value !== '' && !is_numeric($value)) {
                                            $fail('Jumlah yang dihasilkan harus berupa angka yang valid.');
                                        }
                                        if ($value !== null && $value !== '' && $value < 0) {
                                            $fail('Jumlah yang dihasilkan tidak boleh negatif.');
                                        }
                                    };
                                },
                            ]),

                        Forms\Components\Select::make('status')
                            ->label('Status Produksi')
                            ->options([
                                'planned' => 'Direncanakan',
                                'in_progress' => 'Sedang Proses',
                                'completed' => 'Selesai',
                                'canceled' => 'Dibatalkan',
                            ])
                            ->required()
                            ->default('planned')
                            ->native(false),
                    ])->columns(2)
                    ->visible(fn($context) => $context === 'edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('batch_code')
                    ->label('Kode Batch')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('production_date')
                    ->label('Tanggal Produksi')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('qty_planned')
                    ->label('Qty Rencana')
                    ->numeric()
                    ->suffix(' pcs')
                    ->sortable(),

                Tables\Columns\TextColumn::make('qty_produced')
                    ->label('Qty Aktual')
                    ->numeric()
                    ->suffix(' pcs')
                    ->default('-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'planned' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'canceled' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'planned' => 'Direncanakan',
                        'in_progress' => 'Proses',
                        'completed' => 'Selesai',
                        'canceled' => 'Batal',
                    }),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Petugas')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'planned' => 'Direncanakan',
                        'in_progress' => 'Sedang Proses',
                        'completed' => 'Selesai',
                        'canceled' => 'Dibatalkan',
                    ]),

                Tables\Filters\SelectFilter::make('product_id')
                    ->label('Produk')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('production_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('production_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('production_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('markCompleted')
                        ->label('Tandai Selesai')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn($record) => in_array($record->status, ['planned', 'in_progress']))
                        ->requiresConfirmation()
                        ->modalHeading('Selesaikan Produksi')
                        ->modalDescription(fn($record) => "Apakah produksi {$record->product->name} sudah selesai?")
                        ->form([
                            Forms\Components\TextInput::make('qty_produced')
                                ->label('Jumlah yang Dihasilkan')
                                ->required()
                                ->numeric()
                                ->suffix('pcs')
                                ->minValue(1)
                                ->default(fn($record) => $record->qty_planned),
                        ])
                        ->action(function (Production $record, array $data) {
                            $record->update([
                                'qty_produced' => $data['qty_produced'],
                                'status' => 'completed',
                            ]);

                            Notification::make()
                                ->success()
                                ->title('Produksi Selesai')
                                ->body("Produksi {$record->product->name} telah diselesaikan")
                                ->send();
                        }),
                    Tables\Actions\DeleteAction::make()
                        ->visible(fn($record) => $record->status !== 'completed'),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return response()->streamDownload(function () {
                            $productions = Production::with(['product', 'user'])
                                ->orderBy('production_date', 'desc')
                                ->get();

                            $csv = fopen('php://output', 'w');

                            // Header
                            fputcsv($csv, [
                                'Batch Code',
                                'Tanggal Produksi',
                                'Produk',
                                'Qty Rencana',
                                'Qty Aktual',
                                'Status',
                                'Petugas',
                                'Catatan'
                            ]);

                            // Data
                            foreach ($productions as $production) {
                                fputcsv($csv, [
                                    $production->batch_code,
                                    $production->production_date->format('d/m/Y'),
                                    $production->product->name,
                                    $production->qty_planned,
                                    $production->qty_produced ?? '-',
                                    $production->status,
                                    $production->user->name,
                                    $production->notes ?? '-'
                                ]);
                            }

                            fclose($csv);
                        }, 'productions-' . date('Y-m-d') . '.csv');
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Export Data Produksi')
                    ->modalDescription('Download semua data produksi dalam format Excel (CSV)')
                    ->modalSubmitActionLabel('Download'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('production_date', 'desc');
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
            'index' => Pages\ListProductions::route('/'),
            'create' => Pages\CreateProduction::route('/create'),
            'edit' => Pages\EditProduction::route('/{record}/edit'),
        ];
    }
}

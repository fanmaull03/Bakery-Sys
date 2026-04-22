<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecipeResource\Pages;
use App\Filament\Resources\RecipeResource\RelationManagers;
use App\Models\Recipe;
use App\Models\Ingredient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\RawJs;

class RecipeResource extends Resource
{
    protected static ?string $model = Recipe::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Produksi';

    protected static ?string $navigationLabel = 'Resep (BOM)';

    protected static ?int $navigationSort = 1;

    // Hanya untuk panel produksi
    public static function canAccess(): bool
    {
        $user = auth()->user();
        // Hanya Staff Produksi yang bisa akses di panel produksi
        // Admin bisa akses tapi di panel admin mereka sendiri (jika diperlukan)
        return $user && $user->isStaffProduksi();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Resep')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('Produk')
                            ->relationship('product', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Produk')
                                    ->required(),
                                Forms\Components\TextInput::make('sku')
                                    ->label('SKU')
                                    ->required()
                                    ->unique(),
                                Forms\Components\TextInput::make('price')
                                    ->label('Harga Jual')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp'),
                            ])
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Resep (Opsional)')
                            ->maxLength(255)
                            ->placeholder('contoh: Resep Roti Tawar Premium Ver 2.0'),

                        Forms\Components\TextInput::make('yield_qty')
                            ->label('Hasil Produksi (Yield)')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->suffix('pcs')
                            ->minValue(1)
                            ->helperText('Resep ini menghasilkan berapa pcs produk jadi?')
                            ->rules([
                                'required',
                                'numeric',
                                'min:1',
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        if (!is_numeric($value)) {
                                            $fail('Hasil produksi harus berupa angka yang valid.');
                                        }
                                        if ($value < 1) {
                                            $fail('Hasil produksi minimal 1 pcs.');
                                        }
                                    };
                                },
                            ]),

                        Forms\Components\Textarea::make('instructions')
                            ->label('Instruksi Pembuatan')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Tulis langkah-langkah pembuatan produk...'),
                    ])->columns(2),

                Forms\Components\Section::make('Komposisi Bahan (Bill of Materials)')
                    ->schema([
                        Forms\Components\Repeater::make('recipeItems')
                            ->label('Daftar Bahan')
                            ->relationship('recipeItems')
                            ->schema([
                                Forms\Components\Select::make('ingredient_id')
                                    ->label('Bahan Baku')
                                    ->options(Ingredient::all()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, ?int $state) {
                                        if ($state) {
                                            $ingredient = Ingredient::find($state);
                                            if ($ingredient) {
                                                $set('unit_display', $ingredient->unit);
                                                $set('cost_display', $ingredient->cost_per_unit);

                                                // Auto calculate cost
                                                $qty = $get('quantity') ?? 0;
                                                $set('total_cost', $qty * $ingredient->cost_per_unit);
                                            }
                                        }
                                    })
                                    ->columnSpan(2),

                                Forms\Components\TextInput::make('quantity')
                                    ->label('Jumlah')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0.01)
                                    ->step(0.01)
                                    ->reactive()
                                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                        $ingredientId = $get('ingredient_id');
                                        if ($ingredientId && $state) {
                                            $ingredient = Ingredient::find($ingredientId);
                                            if ($ingredient) {
                                                $set('total_cost', $state * $ingredient->cost_per_unit);
                                            }
                                        }
                                    })
                                    ->rules([
                                        'numeric',
                                        'min:0.01',
                                        function () {
                                            return function (string $attribute, $value, \Closure $fail) {
                                                if (!is_numeric($value)) {
                                                    $fail('Jumlah harus berupa angka yang valid.');
                                                }
                                                if ($value <= 0) {
                                                    $fail('Jumlah harus lebih besar dari 0.');
                                                }
                                            };
                                        },
                                    ])
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('unit_display')
                                    ->label('Satuan')
                                    ->content(fn($get) => $get('ingredient_id') ? Ingredient::find($get('ingredient_id'))?->unit ?? '-' : '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('cost_display')
                                    ->label('Harga/Unit')
                                    ->content(fn($get) => $get('ingredient_id')
                                        ? 'Rp ' . number_format(Ingredient::find($get('ingredient_id'))?->cost_per_unit ?? 0, 0, ',', '.')
                                        : '-')
                                    ->columnSpan(1),

                                Forms\Components\Placeholder::make('total_cost')
                                    ->label('Total Biaya')
                                    ->content(function ($get) {
                                        $ingredientId = $get('ingredient_id');
                                        $qty = $get('quantity') ?? 0;

                                        if ($ingredientId && $qty) {
                                            $ingredient = Ingredient::find($ingredientId);
                                            $total = $qty * ($ingredient?->cost_per_unit ?? 0);
                                            return 'Rp ' . number_format($total, 0, ',', '.');
                                        }
                                        return 'Rp 0';
                                    })
                                    ->columnSpan(1),
                            ])
                            ->columns(6)
                            ->defaultItems(1)
                            ->addActionLabel('+ Tambah Bahan')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['ingredient_id'])
                                ? Ingredient::find($state['ingredient_id'])?->name
                                : null
                            )
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Ringkasan Biaya')
                    ->schema([
                        Forms\Components\Placeholder::make('total_recipe_cost')
                            ->label('Total Biaya Resep')
                            ->content(function ($get) {
                                $items = $get('recipeItems') ?? [];
                                $total = 0;

                                foreach ($items as $item) {
                                    if (isset($item['ingredient_id']) && isset($item['quantity'])) {
                                        $ingredient = Ingredient::find($item['ingredient_id']);
                                        $total += ($item['quantity'] * ($ingredient?->cost_per_unit ?? 0));
                                    }
                                }

                                return 'Rp ' . number_format($total, 0, ',', '.');
                            }),

                        Forms\Components\Placeholder::make('cost_per_unit')
                            ->label('HPP per Unit')
                            ->content(function ($get) {
                                $items = $get('recipeItems') ?? [];
                                $yield = $get('yield_qty') ?? 1;
                                $total = 0;

                                foreach ($items as $item) {
                                    if (isset($item['ingredient_id']) && isset($item['quantity'])) {
                                        $ingredient = Ingredient::find($item['ingredient_id']);
                                        $total += ($item['quantity'] * ($ingredient?->cost_per_unit ?? 0));
                                    }
                                }

                                $costPerUnit = $yield > 0 ? $total / $yield : 0;
                                return 'Rp ' . number_format($costPerUnit, 0, ',', '.');
                            }),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Resep')
                    ->searchable()
                    ->default('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('yield_qty')
                    ->label('Hasil Produksi')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' pcs')
                    ->sortable(),

                Tables\Columns\TextColumn::make('recipe_items_count')
                    ->label('Jml Bahan')
                    ->counts('recipeItems')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_cost')
                    ->label('Total Biaya')
                    ->money('IDR')
                    ->getStateUsing(fn($record) => $record->getTotalCost()),

                Tables\Columns\TextColumn::make('cost_per_unit')
                    ->label('HPP/Unit')
                    ->money('IDR')
                    ->getStateUsing(fn($record) => $record->getCostPerUnit())
                    ->description(
                        fn($record) =>
                        $record->product && $record->product->price > 0
                        ? 'Margin: ' . number_format($record->product->getProfitMargin(), 2) . '%'
                        : ''
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('product_id')
                    ->label('Produk')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('viewIngredients')
                        ->label('Lihat Bahan')
                        ->icon('heroicon-o-list-bullet')
                        ->color('info')
                        ->modalHeading(fn($record) => 'Komposisi Bahan: ' . $record->product->name)
                        ->modalContent(fn($record) => view('filament.resources.recipe.view-ingredients', ['recipe' => $record]))
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup'),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('product.name', 'asc');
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
            'index' => Pages\ListRecipes::route('/'),
            'create' => Pages\CreateRecipe::route('/create'),
            'edit' => Pages\EditRecipe::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cake';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produk')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('contoh: Roti Tawar Premium')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                                if (empty($state))
                                    return;

                                // Auto-generate SKU
                                $sku = 'PRD-' . strtoupper(substr(str_replace(' ', '', $state), 0, 5)) . '-' . rand(100, 999);
                                $set('sku', $sku);
                            }),

                        Forms\Components\TextInput::make('sku')
                            ->label('SKU (Stock Keeping Unit)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('Auto-generate dari nama produk'),

                        Forms\Components\FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image() // aktifkan mode image agar preview otomatis
                            ->disk('public') // gunakan disk public
                            ->directory('products') // simpan di folder products
                            ->visibility('public') // pastikan bisa diakses
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']) // format diizinkan
                            ->maxSize(2048) // batas 2MB
                            ->columnSpanFull()
                            ->helperText('Upload gambar produk. Format: JPG, PNG, WebP. Maksimal 2MB')
                            ->imagePreviewHeight('250'),
                    ])->columns(2),

                Forms\Components\Section::make('Harga & Stok')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Harga Jual')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->step(100)
                            ->helperText('Harga jual kepada pelanggan'),

                        Forms\Components\TextInput::make('stock')
                            ->label('Stok Awal')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->suffix('pcs')
                            ->helperText('Stok produk jadi yang tersedia'),

                        Forms\Components\TextInput::make('expiry_period_days')
                            ->label('Masa Simpan')
                            ->required()
                            ->numeric()
                            ->default(3)
                            ->suffix('hari')
                            ->minValue(1)
                            ->helperText('Produk dapat bertahan berapa hari'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(url('/images/no-image.png'))
                    ->visibility('public')
                    ->height(50)
                    ->width(50),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable()
                    ->suffix(' pcs')
                    ->color(fn($state) => $state == 0 ? 'danger' : ($state < 10 ? 'warning' : 'success')),

                Tables\Columns\TextColumn::make('recipe.yield_qty')
                    ->label('Yield Resep')
                    ->suffix(' pcs')
                    ->default('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('cogs')
                    ->label('HPP')
                    ->money('IDR')
                    ->getStateUsing(fn($record) => $record->calculateCOGS())
                    ->toggleable(),

                Tables\Columns\TextColumn::make('profit_margin')
                    ->label('Margin (%)')
                    ->suffix('%')
                    ->getStateUsing(fn($record) => number_format($record->getProfitMargin(), 2))
                    ->color(fn($state) => $state < 20 ? 'danger' : ($state < 40 ? 'warning' : 'success'))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('expiry_period_days')
                    ->label('Masa Simpan')
                    ->numeric()
                    ->suffix(' hari')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('out_of_stock')
                    ->label('Stok Habis')
                    ->query(fn(Builder $query) => $query->where('stock', 0))
                    ->toggle(),

                Tables\Filters\Filter::make('low_stock')
                    ->label('Stok Rendah (< 10)')
                    ->query(fn(Builder $query) => $query->where('stock', '>', 0)->where('stock', '<', 10))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
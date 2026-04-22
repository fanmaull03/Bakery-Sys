<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Models\Sale;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Penjualan (POS)';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Transaksi')
                    ->schema([
                        Forms\Components\TextInput::make('transaction_code')
                            ->label('Kode Transaksi')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Auto-generate')
                            ->columnSpan(1),

                        Forms\Components\DateTimePicker::make('created_at')
                            ->label('Tanggal & Waktu')
                            ->default(now())
                            ->disabled()
                            ->columnSpan(1),

                        Forms\Components\Hidden::make('user_id')
                            ->default(auth()->id()),
                    ])->columns(2),

                Forms\Components\Section::make('Item Penjualan')
                    ->schema([
                        Forms\Components\Repeater::make('saleItems')
                            ->label('Produk')
                            ->relationship('saleItems')
                            ->schema([
                                Forms\Components\Select::make('product_id')
                                    ->label('Produk')
                                    ->options(Product::where('stock', '>', 0)->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                        if ($state) {
                                            $product = Product::find($state);
                                            if ($product) {
                                                $set('unit_price', $product->price);
                                                $qty = $get('quantity') ?? 1;
                                                $set('subtotal', $product->price * $qty);
                                            }
                                        }
                                    })
                                    ->columnSpan(3),

                                Forms\Components\TextInput::make('quantity')
                                    ->label('Jumlah')
                                    ->required()
                                    ->numeric()
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                        $price = $get('unit_price') ?? 0;
                                        $set('subtotal', $price * $state);
                                    })
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('unit_price')
                                    ->label('Harga')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(2),

                                Forms\Components\TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(2),
                            ])
                            ->columns(8)
                            ->defaultItems(1)
                            ->addActionLabel('+ Tambah Produk')
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state): ?string =>
                                isset($state['product_id'])
                                ? Product::find($state['product_id'])?->name
                                : null
                            )
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Pembayaran')
                    ->schema([
                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                'cash' => 'Tunai',
                                'qris' => 'QRIS',
                                'transfer' => 'Transfer Bank',
                                'debit' => 'Kartu Debit',
                            ])
                            ->required()
                            ->default('cash')
                            ->native(false)
                            ->columnSpan(2),

                        Forms\Components\Placeholder::make('total_amount_display')
                            ->label('Total Belanja')
                            ->content(function ($get) {
                                $items = $get('saleItems') ?? [];
                                $total = collect($items)->sum('subtotal');
                                return 'Rp ' . number_format($total, 0, ',', '.');
                            })
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('payment_amount')
                            ->label('Jumlah Bayar')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->reactive()
                            ->columnSpan(2),

                        Forms\Components\Placeholder::make('change_display')
                            ->label('Kembalian')
                            ->content(function ($get) {
                                $items = $get('saleItems') ?? [];
                                $total = collect($items)->sum('subtotal');
                                $payment = $get('payment_amount') ?? 0;
                                $change = max(0, $payment - $total);
                                return 'Rp ' . number_format($change, 0, ',', '.');
                            })
                            ->columnSpan(2),

                        Forms\Components\Hidden::make('total_amount')
                            ->dehydrateStateUsing(fn($get) => collect($get('saleItems') ?? [])->sum('subtotal')),

                        Forms\Components\Hidden::make('change_amount')
                            ->dehydrateStateUsing(function ($get) {
                                $total = collect($get('saleItems') ?? [])->sum('subtotal');
                                $payment = $get('payment_amount') ?? 0;
                                return max(0, $payment - $total);
                            }),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Selesai',
                                'canceled' => 'Dibatalkan',
                            ])
                            ->required()
                            ->default('completed')
                            ->native(false)
                            ->columnSpan(2),
                    ])->columns(4),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_code')
                    ->label('Kode Transaksi')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('saleItems_count')
                    ->label('Jumlah Item')
                    ->counts('saleItems')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                        'transfer' => 'Transfer',
                        'debit' => 'Debit',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'canceled' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'completed' => 'Selesai',
                        'canceled' => 'Batal',
                    }),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kasir')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Selesai',
                        'canceled' => 'Dibatalkan',
                    ]),

                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                        'transfer' => 'Transfer Bank',
                        'debit' => 'Kartu Debit',
                    ]),

                Tables\Filters\Filter::make('created_at')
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
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make()
                        ->visible(fn($record) => $record->status === 'pending'),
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
                            $sales = Sale::with(['saleItems.product', 'user'])
                                ->orderBy('created_at', 'desc')
                                ->get();

                            $csv = fopen('php://output', 'w');

                            // Header
                            fputcsv($csv, [
                                'Kode Transaksi',
                                'Tanggal',
                                'Kasir',
                                'Total',
                                'Pembayaran',
                                'Metode',
                                'Kembalian',
                                'Status',
                                'Items'
                            ]);

                            // Data
                            foreach ($sales as $sale) {
                                $items = $sale->saleItems->map(function ($item) {
                                    return $item->product->name . ' (' . $item->quantity . 'x)';
                                })->join(', ');

                                fputcsv($csv, [
                                    $sale->transaction_code,
                                    $sale->created_at->format('d/m/Y H:i'),
                                    $sale->user->name,
                                    $sale->total_amount,
                                    $sale->payment_amount,
                                    $sale->payment_method,
                                    $sale->change_amount,
                                    $sale->status,
                                    $items
                                ]);
                            }

                            fclose($csv);
                        }, 'sales-' . date('Y-m-d') . '.csv');
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Export Data Penjualan')
                    ->modalDescription('Download semua data penjualan dalam format Excel (CSV)')
                    ->modalSubmitActionLabel('Download'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
            'view' => Pages\ViewSale::route('/{record}'),
        ];
    }
}

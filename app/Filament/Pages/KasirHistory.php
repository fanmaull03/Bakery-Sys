<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Sale;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\Action;
use Filament\Support\Enums\FontWeight;

class KasirHistory extends Page implements HasTable
{
  use InteractsWithTable;

  protected static ?string $navigationIcon = 'heroicon-o-clock';

  protected static string $view = 'filament.pages.kasir-history';

  protected static ?string $title = 'Riwayat Transaksi';

  protected static ?string $navigationLabel = 'Riwayat Transaksi';

  protected static ?int $navigationSort = 2;

  protected static string $routePath = 'riwayat';

  // Hanya Kasir yang bisa akses
  public static function canAccess(): bool
  {
    /** @var User|null $user */
    $user = \Illuminate\Support\Facades\Auth::user();
    return $user instanceof User && $user->isKasir();
  }

  public function table(Table $table): Table
  {
    return $table
      ->query(
        Sale::query()
          ->where('user_id', \Illuminate\Support\Facades\Auth::id()) // Hanya transaksi kasir yang login
          ->with(['user', 'saleItems.product'])
          ->latest()
      )
      ->columns([
        TextColumn::make('transaction_code')
          ->label('Kode Transaksi')
          ->searchable()
          ->sortable()
          ->weight(FontWeight::Bold)
          ->copyable()
          ->icon('heroicon-o-hashtag'),

        TextColumn::make('created_at')
          ->label('Tanggal & Waktu')
          ->dateTime('d M Y, H:i')
          ->sortable()
          ->icon('heroicon-o-calendar'),

        TextColumn::make('customer_name')
          ->label('Nama Pelanggan')
          ->searchable()
          ->default('Walk-in Customer')
          ->icon('heroicon-o-user'),

        TextColumn::make('saleItems')
          ->label('Item')
          ->formatStateUsing(function (Sale $record) {
            return $record->saleItems->count() . ' item';
          })
          ->icon('heroicon-o-shopping-bag'),

        TextColumn::make('total_amount')
          ->label('Total')
          ->money('IDR')
          ->sortable()
          ->weight(FontWeight::Bold)
          ->color('success'),

        TextColumn::make('payment_amount')
          ->label('Dibayar')
          ->money('IDR')
          ->toggleable(isToggledHiddenByDefault: true),

        TextColumn::make('change_amount')
          ->label('Kembalian')
          ->money('IDR')
          ->toggleable(isToggledHiddenByDefault: true),

        TextColumn::make('payment_method')
          ->label('Metode')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'cash' => 'success',
            'debit' => 'info',
            'credit' => 'warning',
            'qris' => 'primary',
            default => 'gray',
          })
          ->formatStateUsing(fn(string $state): string => match ($state) {
            'cash' => 'Tunai',
            'debit' => 'Debit',
            'credit' => 'Kredit',
            'qris' => 'QRIS',
            default => ucfirst($state),
          })
          ->toggleable(),

        TextColumn::make('status')
          ->label('Status')
          ->badge()
          ->color(fn(string $state): string => match ($state) {
            'completed' => 'success',
            'pending' => 'warning',
            'canceled' => 'danger',
            default => 'gray',
          })
          ->formatStateUsing(fn(string $state): string => match ($state) {
            'completed' => 'Selesai',
            'pending' => 'Pending',
            'canceled' => 'Dibatalkan',
            default => ucfirst($state),
          }),
      ])
      ->filters([
        Filter::make('created_at')
          ->form([
            DatePicker::make('from')
              ->label('Dari Tanggal')
              ->placeholder('Pilih tanggal mulai'),
            DatePicker::make('until')
              ->label('Sampai Tanggal')
              ->placeholder('Pilih tanggal akhir'),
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
          })
          ->indicateUsing(function (array $data): array {
            $indicators = [];

            if ($data['from'] ?? null) {
              $indicators[] = 'Dari: ' . \Carbon\Carbon::parse($data['from'])->format('d M Y');
            }

            if ($data['until'] ?? null) {
              $indicators[] = 'Sampai: ' . \Carbon\Carbon::parse($data['until'])->format('d M Y');
            }

            return $indicators;
          }),

        SelectFilter::make('status')
          ->label('Status')
          ->options([
            'completed' => 'Selesai',
            'pending' => 'Pending',
            'canceled' => 'Dibatalkan',
          ])
          ->default('completed'),

        SelectFilter::make('payment_method')
          ->label('Metode Pembayaran')
          ->options([
            'cash' => 'Tunai',
            'debit' => 'Debit',
            'credit' => 'Kredit',
            'qris' => 'QRIS',
          ]),

        Filter::make('today')
          ->label('Hari Ini')
          ->query(fn(Builder $query): Builder => $query->whereDate('created_at', today()))
          ->toggle(),

        Filter::make('this_week')
          ->label('Minggu Ini')
          ->query(fn(Builder $query): Builder => $query->whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
          ]))
          ->toggle(),

        Filter::make('this_month')
          ->label('Bulan Ini')
          ->query(fn(Builder $query): Builder => $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year))
          ->toggle(),
      ])
      ->actions([
        Action::make('view_details')
          ->label('Detail')
          ->icon('heroicon-o-eye')
          ->modalHeading(fn(Sale $record) => 'Detail Transaksi: ' . $record->transaction_code)
          ->modalContent(fn(Sale $record) => view('filament.pages.components.sale-detail-modal', ['sale' => $record]))
          ->modalSubmitAction(false)
          ->modalCancelActionLabel('Tutup')
          ->color('info'),
      ])
      ->defaultSort('created_at', 'desc')
      ->striped()
      ->paginated([10, 25, 50, 100]);
  }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Sale extends Model
{
  use HasFactory;

  /**
   * Eager load relasi yang sering diakses untuk performa
   * - user: untuk tampil siapa yang input transaksi
   * - saleItems.product: untuk list produk di transaksi
   *
   * @var array<int, string>
   */
  protected $with = ['user', 'saleItems.product'];

  protected $fillable = [
    'user_id',
    'transaction_code',
    'customer_name',
    'total_amount',
    'payment_amount',
    'change_amount',
    'payment_method',
    'status',
  ];

  protected $casts = [
    'total_amount' => 'decimal:2',
    'payment_amount' => 'decimal:2',
    'change_amount' => 'decimal:2',
  ];

  // Relationships
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function saleItems(): HasMany
  {
    return $this->hasMany(SaleItem::class);
  }

  public function inventoryLogs(): MorphMany
  {
    return $this->morphMany(InventoryLog::class, 'reference');
  }

  // Helper Methods
  public function calculateTotal(): float
  {
    return $this->saleItems->sum('subtotal');
  }

  public function calculateChange(): float
  {
    if ($this->payment_amount) {
      return max(0, $this->payment_amount - $this->total_amount);
    }
    return 0;
  }

  // Generate transaction code
  public static function generateTransactionCode(): string
  {
    $date = now()->format('Ymd');
    $lastSale = self::whereDate('created_at', today())
      ->orderBy('id', 'desc')
      ->first();

    $sequence = $lastSale ? (intval(substr($lastSale->transaction_code, -4)) + 1) : 1;

    return "INV-{$date}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
  }

  // Auto-generate transaction code
  protected static function boot()
  {
    parent::boot();

    static::creating(function ($sale) {
      if (!$sale->transaction_code) {
        $sale->transaction_code = self::generateTransactionCode();
      }
    });
  }
}

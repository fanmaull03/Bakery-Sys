<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
  use HasFactory;

  /**
   * Eager load product untuk performa
   * Product selalu dibutuhkan saat tampil list item
   * TIDAK load sale untuk hindari circular dependency
   *
   * @var array<int, string>
   */
  protected $with = ['product'];

  protected $fillable = [
    'sale_id',
    'product_id',
    'quantity',
    'unit_price',
    'subtotal',
  ];

  protected $casts = [
    'quantity' => 'integer',
    'unit_price' => 'decimal:2',
    'subtotal' => 'decimal:2',
  ];

  // Relationships
  public function sale(): BelongsTo
  {
    return $this->belongsTo(Sale::class);
  }

  public function product(): BelongsTo
  {
    return $this->belongsTo(Product::class);
  }

  // Helper Methods
  public function calculateSubtotal(): float
  {
    return $this->quantity * $this->unit_price;
  }
}

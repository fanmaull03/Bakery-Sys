<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryLog extends Model
{
  use HasFactory;

  /**
   * Eager load relasi untuk performa
   * - user: untuk tampil siapa yang melakukan perubahan inventory
   * - item: ingredient atau product yang berubah
   *
   * @var array<int, string>
   */
  protected $with = ['user', 'item'];

  protected $fillable = [
    'item_type',
    'item_id',
    'type',
    'quantity',
    'stock_after',
    'description',
    'reference_type',
    'reference_id',
    'user_id',
  ];

  protected $casts = [
    'quantity' => 'decimal:2',
    'stock_after' => 'decimal:2',
  ];

  // Polymorphic Relationships
  public function item(): MorphTo
  {
    return $this->morphTo();
  }

  public function reference(): MorphTo
  {
    return $this->morphTo();
  }

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  // Scopes
  public function scopeIngredients($query)
  {
    return $query->where('item_type', Ingredient::class);
  }

  public function scopeProducts($query)
  {
    return $query->where('item_type', Product::class);
  }

  public function scopeStockIn($query)
  {
    return $query->where('type', 'in');
  }

  public function scopeStockOut($query)
  {
    return $query->where('type', 'out');
  }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Production extends Model
{
  use HasFactory;

  /**
   * Eager load relasi untuk performa
   * - user: untuk tampil siapa yang produksi
   * - product: untuk nama produk & detail
   *
   * @var array<int, string>
   */
  protected $with = ['user', 'product'];

  protected $fillable = [
    'user_id',
    'product_id',
    'qty_planned',
    'qty_produced',
    'production_date',
    'batch_code',
    'status',
  ];

  protected $casts = [
    'qty_planned' => 'integer',
    'qty_produced' => 'integer',
    'production_date' => 'date',
  ];

  // Relationships
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function product(): BelongsTo
  {
    return $this->belongsTo(Product::class);
  }

  public function productionRecipeUsages(): HasMany
  {
    return $this->hasMany(ProductionRecipeUsage::class);
  }

  public function inventoryLogs(): MorphMany
  {
    return $this->morphMany(InventoryLog::class, 'reference');
  }

  // Helper Methods
  public function generateBatchCode(): string
  {
    $date = $this->production_date->format('Ymd');
    $productCode = strtoupper(substr($this->product->name, 0, 3));
    $random = strtoupper(substr(uniqid(), -4));

    return "BATCH-{$productCode}-{$date}-{$random}";
  }

  // Auto-generate batch code jika belum ada
  protected static function boot()
  {
    parent::boot();

    static::creating(function ($production) {
      if (!$production->batch_code) {
        $production->batch_code = $production->generateBatchCode();
      }
    });
  }
}

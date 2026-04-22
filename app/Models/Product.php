<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
  use HasFactory;

  /**
   * Eager load recipe untuk performa di laptop kentang
   * Recipe sering diakses untuk hitung cost & production
   * HANYA load recipe, TIDAK load recipeItems untuk hindari query berlebihan
   *
   * @var array<int, string>
   */
  protected $with = ['recipe'];

  protected $fillable = [
    'name',
    'sku',
    'price',
    'stock',
    'expiry_period_days',
    'image',
  ];

  protected $casts = [
    'price' => 'decimal:2',
    'stock' => 'integer',
    'expiry_period_days' => 'integer',
  ];

  // Relationships
  public function recipe(): HasOne
  {
    return $this->hasOne(Recipe::class);
  }

  public function productions(): HasMany
  {
    return $this->hasMany(Production::class);
  }

  public function saleItems(): HasMany
  {
    return $this->hasMany(SaleItem::class);
  }

  public function inventoryLogs(): MorphMany
  {
    return $this->morphMany(InventoryLog::class, 'item');
  }

  // Helper Methods
  public function isAvailable(): bool
  {
    return $this->stock > 0;
  }

  public function addStock(int $quantity, string $description, ?User $user = null, ?Model $reference = null): void
  {
    $this->stock += $quantity;
    $this->save();

    // Log inventory movement
    $this->inventoryLogs()->create([
      'type' => 'in',
      'quantity' => $quantity,
      'stock_after' => $this->stock,
      'description' => $description,
      'user_id' => $user?->id,
      'reference_type' => $reference ? get_class($reference) : null,
      'reference_id' => $reference?->id,
    ]);
  }

  public function reduceStock(int $quantity, string $description, ?User $user = null, ?Model $reference = null): void
  {
    $this->stock -= $quantity;
    $this->save();

    // Log inventory movement
    $this->inventoryLogs()->create([
      'type' => 'out',
      'quantity' => $quantity,
      'stock_after' => $this->stock,
      'description' => $description,
      'user_id' => $user?->id,
      'reference_type' => $reference ? get_class($reference) : null,
      'reference_id' => $reference?->id,
    ]);
  }

  // Kalkulasi HPP (Harga Pokok Produksi)
  public function calculateCOGS(): float
  {
    if (!$this->recipe) {
      return 0;
    }

    $totalCost = 0;

    foreach ($this->recipe->recipeItems as $item) {
      $totalCost += ($item->quantity * $item->ingredient->cost_per_unit);
    }

    // Hitung per unit jika yield > 1
    if ($this->recipe->yield_qty > 0) {
      return $totalCost / $this->recipe->yield_qty;
    }

    return $totalCost;
  }

  // Kalkulasi profit margin
  public function getProfitMargin(): float
  {
    $cogs = $this->calculateCOGS();
    if ($cogs == 0) {
      return 0;
    }

    return (($this->price - $cogs) / $this->price) * 100;
  }

  // Accessor URL gambar penuh
  public function getImageUrlAttribute(): ?string
  {
    if (!$this->image)
      return null;
    $base = \config('filesystems.disks.public.url') ?? url('/storage');
    return rtrim($base, '/') . '/' . ltrim($this->image, '/');
  }
}

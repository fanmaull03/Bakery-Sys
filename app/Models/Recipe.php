<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
  use HasFactory;

  /**
   * Eager load relasi untuk performa
   * - recipeItems.ingredient: untuk hitung total cost
   * TIDAK load product untuk hindari circular dependency (Product -> Recipe -> Product)
   *
   * @var array<int, string>
   */
  protected $with = ['recipeItems.ingredient'];

  protected $fillable = [
    'product_id',
    'name',
    'instructions',
    'yield_qty',
  ];

  protected $casts = [
    'yield_qty' => 'decimal:2',
  ];

  // Relationships
  public function product(): BelongsTo
  {
    return $this->belongsTo(Product::class);
  }

  public function recipeItems(): HasMany
  {
    return $this->hasMany(RecipeItem::class);
  }

  // Helper Methods
  public function getTotalCost(): float
  {
    $total = 0;

    foreach ($this->recipeItems as $item) {
      $total += ($item->quantity * $item->ingredient->cost_per_unit);
    }

    return $total;
  }

  public function getCostPerUnit(): float
  {
    if ($this->yield_qty > 0) {
      return $this->getTotalCost() / $this->yield_qty;
    }

    return $this->getTotalCost();
  }

  // Validasi apakah semua bahan tersedia untuk produksi
  public function canProduce(int $quantity): array
  {
    $result = [
      'can_produce' => true,
      'missing_ingredients' => []
    ];

    $multiplier = $quantity / $this->yield_qty;

    foreach ($this->recipeItems as $item) {
      $requiredQty = $item->quantity * $multiplier;
      $availableStock = $item->ingredient->current_stock;

      if ($availableStock < $requiredQty) {
        $result['can_produce'] = false;
        $result['missing_ingredients'][] = [
          'ingredient' => $item->ingredient->name,
          'required' => $requiredQty,
          'available' => $availableStock,
          'shortage' => $requiredQty - $availableStock,
        ];
      }
    }

    return $result;
  }
}

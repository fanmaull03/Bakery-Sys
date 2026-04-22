<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeItem extends Model
{
  use HasFactory;

  /**
   * Eager load ingredient untuk performa
   * Ingredient selalu dibutuhkan untuk hitung cost
   *
   * @var array<int, string>
   */
  protected $with = ['ingredient'];

  protected $fillable = [
    'recipe_id',
    'ingredient_id',
    'quantity',
  ];

  protected $casts = [
    'quantity' => 'decimal:4',
  ];

  // Relationships
  public function recipe(): BelongsTo
  {
    return $this->belongsTo(Recipe::class);
  }

  public function ingredient(): BelongsTo
  {
    return $this->belongsTo(Ingredient::class);
  }

  // Helper Methods
  public function getTotalCost(): float
  {
    return $this->quantity * $this->ingredient->cost_per_unit;
  }
}

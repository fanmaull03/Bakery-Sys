<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionRecipeUsage extends Model
{
  use HasFactory;

  /**
   * Eager load ingredient untuk performa
   * Ingredient selalu dibutuhkan untuk tampil detail bahan
   *
   * @var array<int, string>
   */
  protected $with = ['ingredient'];

  protected $fillable = [
    'production_id',
    'ingredient_id',
    'qty_used',
  ];

  protected $casts = [
    'qty_used' => 'decimal:4',
  ];

  // Relationships
  public function production(): BelongsTo
  {
    return $this->belongsTo(Production::class);
  }

  public function ingredient(): BelongsTo
  {
    return $this->belongsTo(Ingredient::class);
  }
}

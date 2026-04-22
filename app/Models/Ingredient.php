<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'current_stock',
        'cost_per_unit',
        'min_stock_alert',
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
        'min_stock_alert' => 'integer',
    ];

    // Relationships
    public function recipeItems(): HasMany
    {
        return $this->hasMany(RecipeItem::class);
    }

    public function productionRecipeUsages(): HasMany
    {
        return $this->hasMany(ProductionRecipeUsage::class);
    }

    public function inventoryLogs(): MorphMany
    {
        return $this->morphMany(InventoryLog::class, 'item');
    }

    // Helper Methods
    public function isLowStock(): bool
    {
        return $this->current_stock <= $this->min_stock_alert;
    }

    public function addStock(float $quantity, string $description, ?User $user = null, ?Model $reference = null): void
    {
        $this->current_stock += $quantity;
        $this->save();

        // Log inventory movement
        $this->inventoryLogs()->create([
            'type' => 'in',
            'quantity' => $quantity,
            'stock_after' => $this->current_stock,
            'description' => $description,
            'user_id' => $user?->id,
            'reference_type' => $reference ? get_class($reference) : null,
            'reference_id' => $reference?->id,
        ]);
    }

    public function reduceStock(float $quantity, string $description, ?User $user = null, ?Model $reference = null): void
    {
        $this->current_stock -= $quantity;
        $this->save();

        // Log inventory movement
        $this->inventoryLogs()->create([
            'type' => 'out',
            'quantity' => $quantity,
            'stock_after' => $this->current_stock,
            'description' => $description,
            'user_id' => $user?->id,
            'reference_type' => $reference ? get_class($reference) : null,
            'reference_id' => $reference?->id,
        ]);
    }

    // Scope untuk low stock alert
    public function scopeLowStock($query)
    {
        return $query->whereColumn('current_stock', '<=', 'min_stock_alert');
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ingredient extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name', 'unit_id', 'stock', 'min_stock',
    ];
    public function unit(): BelongsTo
    {
        return $this->belongsTo(CatalogValue::class, 'unit_id');
    }
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'recipes', 'ingredient_id', 'product_id')->withPivot('qty');
    }
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
    public function extras(): HasMany
    {
        return $this->hasMany(Extra::class);
    }
    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
    public function isLow(): bool
    {
        return (float) $this->stock <= (float) $this->min_stock;
    }
}
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogValue extends Model
{
    protected $table = 'catalog_values';
    protected $primaryKey = 'id';
    protected $fillable = [
        'catalog_id', 'name', 'slug', 'icon', 'meta', 'sort', 'active',
    ];
    protected $casts = [
        'active' => 'boolean',
    ];
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class, 'catalog_id');
    }
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_flavor', 'flavor_id', 'product_id');
    }
    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class, 'unit_id');
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'service_type_id');
    }
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'payment_method_id');
    }
    public function scopeOfCatalog(Builder $query, string $slug): Builder
    {
        return $query->whereHas('catalog', fn ($q) => $q->where('slug', $slug));
    }
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}

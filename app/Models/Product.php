<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'category_id', 'name', 'price', 'has_sizes', 'active', 'created_at'
    ];
    public function flavors(): BelongsToMany
    {
        return $this->belongsToMany(CatalogValue::class, 'product_flavor', 'product_id', 'flavor_id');
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipes', 'product_id', 'ingredient_id')->withPivot('qty');
    }
}

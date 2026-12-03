<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Extra extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name', 'price', 'ingredient_id', 'ingredient_qty', 'active',
    ];
    protected $casts = [
        'active' => 'boolean',
    ];
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_extra', 'extra_id', 'category_id');
    }
    public function orderItemExtras(): HasMany
    {
        return $this->hasMany(OrderItemExtra::class);
    }
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
    public function scopeForCategory(Builder $query, int $categoryId): Builder
    {
        return $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
    }
}
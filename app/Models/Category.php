<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'name', 'lowercasename', 'icon'
    ];
    public function extras(): BelongsToMany
    {
        return $this->belongsToMany(Extra::class, 'category_extra', 'category_id', 'extra_id');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}

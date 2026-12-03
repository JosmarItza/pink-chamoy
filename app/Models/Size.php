<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Size extends Model
{
    protected $table = 'sizes';

    protected $fillable = [
        'name',
        'price_delta',
        'factor',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'size_id');
    }
}
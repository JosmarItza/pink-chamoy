<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'order_id', 'product_id', 'product_name', 'size_id', 'flavor', 'qty', 'unit_price'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function extras(): HasMany
    {
        return $this->hasMany(OrderItemExtra::class, 'order_item_id');
    }
    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'size_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductFlavor extends Pivot
{
    protected $table = 'product_flavor';

    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'flavor_id',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function flavor(): BelongsTo
    {
        return $this->belongsTo(CatalogValue::class, 'flavor_id');
    }
}
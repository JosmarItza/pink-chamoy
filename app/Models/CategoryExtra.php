<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryExtra extends Model
{
    protected $table = 'category_extra';

    protected $fillable = [
        'extra_id', 'category_id'
    ];
    public function extra(): BelongsTo
    {
        return $this->belongsTo(Extra::class, 'extra_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}

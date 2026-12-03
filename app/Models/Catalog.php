<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Catalog extends Model
{
    protected $table = 'catalogs';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function values(): HasMany
    {
        return $this->hasMany(CatalogValue::class)->orderBy('sort');
    }

    public function activeValues(): HasMany
    {
        return $this->values()->where('active', true);
    }
}

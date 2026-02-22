<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProductItem;
use App\Models\ProductIn;

class Source extends Model
{
    protected $table = 'sources';

    protected $fillable = [
        'name',
    ];

    public function productItem(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function productIn(): HasMany
    {
        return $this->hasMany(ProductIn::class);
    }
}

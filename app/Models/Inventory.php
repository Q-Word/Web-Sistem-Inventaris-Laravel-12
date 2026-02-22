<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProductItem;

class Inventory extends Model
{
    protected $table = 'inventories';

    protected $fillable = [
        'inventory_code',
        'name',
        'category_id',
        'unit_id',
        'stock',
        'description',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function productItems(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }
}

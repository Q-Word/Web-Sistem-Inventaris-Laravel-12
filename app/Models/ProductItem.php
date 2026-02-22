<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Inventory;
use App\Models\Source;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProductIn;
use App\Models\ProductOut;

class ProductItem extends Model
{
    use SoftDeletes;

    protected $table = 'product_items';

    protected $fillable = [
        'inventory_id',
        'name',
        'registration_number',
        'brand',
        'type',
        'size',
        'material',
        'production_date',
        'nomor_pabrik',
        'nomor_rangka',
        'nomor_mesin',
        'nomor_polisi',
        'nomor_bpkb',
        'source_id',
        'price',
        'description',
        'status',
    ];

    protected $casts = [
        'production_date' => 'date',
        'price' => 'decimal:2',
        'registration_number' => 'integer',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function productIn(): HasMany
    {
        return $this->hasMany(ProductIn::class);
    }

    public function productOut(): HasMany
    {
        return $this->hasMany(ProductOut::class);
    }
}

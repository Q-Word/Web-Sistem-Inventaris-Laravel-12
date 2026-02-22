<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\ProductItem;
use App\Models\Cause;

class ProductOut extends Model
{
    protected $table = 'product_outs';

    protected $fillable = [
        'user_id',
        'product_item_id',
        'cause_id',
        'out_date',
        'description',
    ];

    protected $casts = [
        'out_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class);
    }

    public function cause(): BelongsTo
    {
        return $this->belongsTo(Cause::class);
    }
}

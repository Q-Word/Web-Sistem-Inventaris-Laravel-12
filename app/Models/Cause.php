<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductOut;

class Cause extends Model
{
    protected $table = 'causes';

    protected $fillable = [
        'name',
    ];

    public function productOuts()
    {
        return $this->hasMany(ProductOut::class);
    }
}

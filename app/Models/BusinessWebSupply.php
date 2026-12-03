<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebSupply extends Model
{
    protected $table = 'b0972_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'last_cost', 'next_delivery', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}

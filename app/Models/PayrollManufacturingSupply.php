<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingSupply extends Model
{
    protected $table = 'b0177_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'preferred', 'min_order', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}

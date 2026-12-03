<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingCash extends Model
{
    protected $table = 'b0177_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'tax_amount', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}

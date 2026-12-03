<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingParty extends Model
{
    protected $table = 'b0177_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'money_amount', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

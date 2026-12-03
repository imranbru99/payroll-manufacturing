<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingRecord extends Model
{
    protected $table = 'b0177_record';

    protected $fillable = ['pay_period', 'worker_name', 'hours_worked', 'machine_code', 'owner_name', 'handler_name'];

    protected $casts = ['hours_worked' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingDiary extends Model
{
    protected $table = 'b0177_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_on', 'happened_at', 'entry_body', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'public_flag' => 'boolean'];
}

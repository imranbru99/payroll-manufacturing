<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollManufacturingCrew extends Model
{
    protected $table = 'b0177_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'badge_code', 'crew_note', 'language_name'];

    protected $casts = [];
}

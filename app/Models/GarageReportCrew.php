<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportCrew extends Model
{
    protected $table = 'b0745_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'emergency_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'hourly_rate' => 'decimal:2'];
}

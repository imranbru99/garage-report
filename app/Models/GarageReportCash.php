<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportCash extends Model
{
    protected $table = 'b0745_cash';

    protected $fillable = ['payer_name', 'method_name', 'money_state', 'chase_on', 'late_fee', 'money_note'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportParty extends Model
{
    protected $table = 'b0745_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'location_name', 'money_amount', 'window_start'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'window_start' => 'datetime'];
}

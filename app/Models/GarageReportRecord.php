<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportRecord extends Model
{
    protected $table = 'b0745_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'priority_band', 'tax_amount', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

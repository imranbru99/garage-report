<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportDiary extends Model
{
    protected $table = 'b0745_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'severity', 'next_step', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}

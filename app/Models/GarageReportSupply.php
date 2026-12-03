<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageReportSupply extends Model
{
    protected $table = 'b0745_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'quality_ok', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingSupply extends Model
{
    protected $table = 'b0027_supply';

    protected $fillable = ['supplier_name', 'item_name', 'min_order', 'contract_until', 'quality_ok', 'warehouse_name'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}

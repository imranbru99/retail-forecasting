<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingRecord extends Model
{
    protected $table = 'b0027_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'location_name', 'window_end'];

    protected $casts = ['shelf_price' => 'decimal:2', 'window_end' => 'datetime'];
}

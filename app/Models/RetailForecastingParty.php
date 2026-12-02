<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingParty extends Model
{
    protected $table = 'b0027_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'shopper_note', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}

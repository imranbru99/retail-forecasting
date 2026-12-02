<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingCash extends Model
{
    protected $table = 'b0027_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'paid_amount', 'late_fee', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}

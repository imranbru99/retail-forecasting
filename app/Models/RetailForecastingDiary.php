<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingDiary extends Model
{
    protected $table = 'b0027_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}

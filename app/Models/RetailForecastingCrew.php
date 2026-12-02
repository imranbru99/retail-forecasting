<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailForecastingCrew extends Model
{
    protected $table = 'b0027_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'station_name', 'badge_code', 'emergency_name'];

    protected $casts = [];
}

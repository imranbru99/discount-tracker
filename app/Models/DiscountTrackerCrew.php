<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTrackerCrew extends Model
{
    protected $table = 'b0018_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'hours_week', 'station_name', 'badge_code'];

    protected $casts = ['hired_on' => 'date'];
}

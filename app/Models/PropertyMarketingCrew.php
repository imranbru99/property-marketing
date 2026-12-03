<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingCrew extends Model
{
    protected $table = 'b0441_crew';

    protected $fillable = ['station_name', 'skill_name', 'review_on', 'badge_code', 'emergency_name', 'hours_week'];

    protected $casts = ['review_on' => 'date'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebCrew extends Model
{
    protected $table = 'b0972_crew';

    protected $fillable = ['crew_name', 'role_title', 'active_crew', 'station_name', 'review_on', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}

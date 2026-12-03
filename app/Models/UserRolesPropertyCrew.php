<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertyCrew extends Model
{
    protected $table = 'b0437_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'emergency_name', 'hours_week', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'active_crew' => 'boolean'];
}

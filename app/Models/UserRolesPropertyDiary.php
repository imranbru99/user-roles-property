<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertyDiary extends Model
{
    protected $table = 'b0437_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'owner_name', 'minutes_spent', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertyParty extends Model
{
    protected $table = 'b0437_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'window_start', 'external_ref', 'source_name'];

    protected $casts = ['since_on' => 'date', 'window_start' => 'datetime'];
}

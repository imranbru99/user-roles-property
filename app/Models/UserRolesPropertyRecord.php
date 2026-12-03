<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertyRecord extends Model
{
    protected $table = 'b0437_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'opened_on', 'balance_due'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean', 'opened_on' => 'date', 'balance_due' => 'decimal:2'];
}

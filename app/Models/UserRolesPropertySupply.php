<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertySupply extends Model
{
    protected $table = 'b0437_supply';

    protected $fillable = ['contact_name', 'min_order', 'quality_ok', 'warehouse_name', 'currency_code', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'preferred' => 'boolean'];
}

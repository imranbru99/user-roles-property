<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesPropertyCash extends Model
{
    protected $table = 'b0437_cash';

    protected $fillable = ['reference_code', 'chase_on', 'late_fee', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}

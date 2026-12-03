<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebCash extends Model
{
    protected $table = 'b0972_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'money_state', 'late_fee', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}

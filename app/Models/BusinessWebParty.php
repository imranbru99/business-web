<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebParty extends Model
{
    protected $table = 'b0972_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'location_name', 'handler_name', 'external_ref'];

    protected $casts = [];
}

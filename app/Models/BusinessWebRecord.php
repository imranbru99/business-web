<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebRecord extends Model
{
    protected $table = 'b0972_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'owner_name', 'channel_name', 'quantity_count'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date'];
}

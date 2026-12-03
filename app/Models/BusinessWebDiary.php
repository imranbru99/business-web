<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessWebDiary extends Model
{
    protected $table = 'b0972_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'entry_body', 'witness_name', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}

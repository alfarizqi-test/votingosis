<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'election_name',
        'start_time',
        'end_time',
        'is_active'
    ];
}

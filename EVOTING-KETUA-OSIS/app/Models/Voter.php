<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    protected $table = 'voters';

    protected $fillable = [ 
        'nis',
        'name',
        'token',
        'is_voted',
        'voted_at'
    ];
}

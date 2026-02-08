<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Candidate extends Model
{
    protected $table = 'candidates';

    protected $fillable = [
        'candidate_number',
        'name',
        'vision',
        'mission',
        'photo_path',
        'total_votes',
    ];

    public function votes() : HasMany {
        return $this->hasMany(Vote::class);
    }
}

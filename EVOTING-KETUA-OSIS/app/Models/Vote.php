<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $table = 'votes';

    protected $fillable = [
        'candidate_id',
    ];

    public function candidate(): BelongsTo {
        return $this->belongsTo(Candidate::class);
    }
}

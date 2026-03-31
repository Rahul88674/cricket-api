<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = [
        'match_id',
        'runs',
        'wickets',
        'overs',
        'batting_team',
        'last_action'
    ];

    public function cricketMatch()
    {
        return $this->belongsTo(CricketMatch::class, 'match_id');
    }
}
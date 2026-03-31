<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BallByBall extends Model
{
    protected $table = 'ball_by_ball';

    protected $fillable = [
        'match_id',
        'over_number',
        'ball_number',
        'runs_scored',
        'is_wicket',
        'is_four',
        'is_six',
        'action_text'
    ];

    public function cricketMatch()
    {
        return $this->belongsTo(CricketMatch::class, 'match_id');
    }
}
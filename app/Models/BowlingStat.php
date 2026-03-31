<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BowlingStat extends Model
{
    protected $table = 'bowling_stats';

    protected $fillable = [
        'match_id',
        'player_id',
        'innings',
        'overs',
        'balls_bowled',
        'runs_given',
        'wickets',
        'is_bowling',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id');
    }
}
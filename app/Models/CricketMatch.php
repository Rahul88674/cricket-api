<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CricketMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'team1',
        'team2',
        'venue',
        'status',
        'total_overs',
        'toss_winner',
        'toss_choice',
        'current_innings',
        'target',
        'first_innings_score',
        'first_innings_wickets',
        'first_innings_overs',
        'first_innings_batting_team',
        'current_striker_id',
        'current_nonstriker_id',
        'current_bowler_id',
    ];

    public function score()
    {
        return $this->hasOne(Score::class, 'match_id');
    }

    public function players()
    {
        return $this->hasMany(Player::class, 'match_id');
    }

    public function striker()
    {
        return $this->belongsTo(Player::class, 'current_striker_id');
    }

    public function nonStriker()
    {
        return $this->belongsTo(Player::class, 'current_nonstriker_id');
    }

    public function bowler()
    {
        return $this->belongsTo(Player::class, 'current_bowler_id');
    }
}
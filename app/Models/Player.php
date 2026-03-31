<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'match_id',
        'name',
        'team',
        'role'
    ];

    public function battingStats()
    {
        return $this->hasMany(BattingStat::class, 'player_id');
    }

    public function bowlingStats()
    {
        return $this->hasMany(BowlingStat::class, 'player_id');
    }

    public function currentBattingStat($innings)
    {
        return $this->battingStats()->where('innings', $innings)->first();
    }

    public function currentBowlingStat($innings)
    {
        return $this->bowlingStats()->where('innings', $innings)->first();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BattingStat extends Model
{
    protected $table = 'batting_stats';

    protected $fillable = [
        'match_id',
        'player_id',
        'innings',
        'runs',
        'balls',
        'fours',
        'sixes',
        'is_out',
        'is_batting',
        'is_striker',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id');
    }
}
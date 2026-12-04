<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Players extends Model
{
    protected $table = 'players';
    protected $fillable = [
        'team_id',
        'player_first_name',
        'player_last_name',
        'player_jersey_number',
        'paid'
    ];
}

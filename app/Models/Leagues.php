<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Leagues extends Model
{
    use HasUuids;
    protected $table = 'leagues';
    protected $fillable = [
        'management_id',
        'league_name',
        'ongoing',
        'finished_at'
    ];
}

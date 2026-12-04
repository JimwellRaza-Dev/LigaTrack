<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Teams extends Model
{
    use HasUuids;
    protected $table = 'teams';
    protected $fillable = [
        'division_id',
        'team_name'
    ];
}

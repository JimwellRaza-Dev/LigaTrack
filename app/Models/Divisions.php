<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Divisions extends Model
{
    use HasUuids;
    protected $table = 'divisions';
    protected $fillable = [
        'league_id',
        'division_type'
    ];
}

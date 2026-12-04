<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Matches extends Model
{
    use HasUuids;

    protected $table = 'matches';

    protected $fillable = [
        'division_id',
        'match_type',
        'team_A',
        'team_B',
        'quarter_1_to_3_duration',
        'quarter_4_duration',
        'overtime_duration',
        'started',
        'postponed',
        'scheduled_at',
        'finished_at',
    ];

    protected $casts = [
        'started' => 'boolean',
        'postponed' => 'boolean',
        'scheduled_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function toListItem(): array
    {
        return [
            'id' => $this->id,
            'match_type' => $this->match_type,
            'starts_at' => $this->scheduled_at?->format('Y-m-d\TH:i'),
            'status' => match (true) {
                $this->finished_at !== null => 'finished',
                (bool) $this->postponed => 'postponed',
                (bool) $this->started => 'ongoing',
                default => 'scheduled',
            },
            'home' => $this->team_A,
            'away' => $this->team_B,
        ];
    }
}
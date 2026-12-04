<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Matches;
use App\Models\Teams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MatchController extends Controller
{
    public function addMatches(Request $request)
    {
        $teamInDivision = Rule::exists('teams', 'id')
            ->where('division_id', $request->input('division_id'));

        $data = $request->validate([
            'division_id' => ['required', 'string', 'exists:divisions,id'],
            'match_type' => ['required', 'string', 'in:elimination_round,quarter_finals,semi_finals,battle_for_third,finals'],
            'quarter_1_to_3_duration' => ['required', 'integer', 'between:1,60'],
            'quarter_4_duration' => ['required', 'integer', 'between:1,60'],
            'overtime_duration' => ['required', 'integer', 'between:1,60'],

            'matches' => ['required', 'array', 'min:1', 'max:50'],
            'matches.*.home_team_id' => ['required', $teamInDivision],
            'matches.*.away_team_id' => ['required', 'different:matches.*.home_team_id', $teamInDivision],
            'matches.*.scheduled_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ]);

        $names = Teams::where('division_id', $data['division_id'])->pluck('team_name', 'id');

        $matches = DB::transaction(fn () => collect($data['matches'])->map(
            fn (array $match) => Matches::create([
                'division_id' => $data['division_id'],
                'match_type' => $data['match_type'],
                'team_A' => $names[$match['home_team_id']],
                'team_B' => $names[$match['away_team_id']],
                'quarter_1_to_3_duration' => $data['quarter_1_to_3_duration'],
                'quarter_4_duration' => $data['quarter_4_duration'],
                'overtime_duration' => $data['overtime_duration'],
                'scheduled_at' => $match['scheduled_at'] ?? null,
            ])
        ));

        return response()->json([
            'success' => true,
            'message' => 'Matches added successfully.',
            'matches' => $matches->map->toListItem()->values(),
        ], 201);
    }
}
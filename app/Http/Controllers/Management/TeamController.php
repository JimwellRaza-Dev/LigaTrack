<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Players;
use App\Models\Teams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function addTeam(Request $request)
    {
        $v_data = $request->validate([
            'division_id' => 'required|string|exists:divisions,id',
            'team_name' => 'required|string|max:255',
            'players' => 'array',
            'players.*.player_jersey_number' => 'nullable|integer|min:0|max:999',
            'players.*.player_first_name' => 'required|string|max:100',
            'players.*.player_last_name' => 'required|string|max:100',
            'players.*.registration_paid' => 'boolean',
        ]);

        $players = $v_data['players'] ?? [];

        $team = DB::transaction(function () use ($v_data, $players) {
            $team = Teams::create([
                'division_id' => $v_data['division_id'],
                'team_name'   => $v_data['team_name'],
            ]);

            foreach ($players as $player) {
                Players::create([
                    'team_id'              => $team->id,
                    'player_first_name'    => $player['player_first_name'],
                    'player_last_name'     => $player['player_last_name'],
                    'player_jersey_number' => $player['player_jersey_number'] ?? null,
                    'paid'                 => $player['registration_paid'] ?? false,
                ]);
            }

            return $team;
        });

        return response()->json([
            'success' => true,
            'message' => 'Team successfully added!',
            'team' => [
                'id'            => $team->id,
                'team_name'     => $team->team_name, 
                'players_count' => count($players),
            ],
        ]);
    }
}
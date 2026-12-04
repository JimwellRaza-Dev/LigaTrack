<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Players;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    
    public function addPlayers(Request $request)
    {
        $v_data = $request->validate([
            'team_id' => 'required|string|exists:teams,id',
            'players' => 'required|array|min:1',
            'players.*.player_first_name' => 'required|string|max:100',
            'players.*.player_last_name' => 'required|string|max:100',
            'players.*.player_jersey_number' => [
                'required', 'integer', 'min:0', 'max:999',
                'distinct', // no two rows in this request may share a number
                Rule::unique('players', 'player_jersey_number')->where('team_id', $request->input('team_id')),
            ],
            'players.*.paid' => 'boolean',
        ], [
            'players.*.player_jersey_number.unique' => 'That jersey number is already taken on this team.',
            'players.*.player_jersey_number.distinct' => 'This jersey number is used more than once.',
        ]);

        $created = DB::transaction(function () use ($v_data) {
            return collect($v_data['players'])->map(fn ($player) => Players::create([
                'team_id' => $v_data['team_id'],
                'player_first_name' => $player['player_first_name'],
                'player_last_name' => $player['player_last_name'],
                'player_jersey_number' => $player['player_jersey_number'],
                'paid' => $player['paid'] ?? false,
            ]));
        });

        $count = $created->count();

        return response()->json([
            'success' => true,
            'message' => $count === 1 ? 'Player successfully added!' : "{$count} players successfully added!",
            'players' => $created->map(fn ($player) => $this->payload($player))->values(),
        ]);
    }

    public function addPlayer(Request $request)
    {
        $v_data = $request->validate([
            'team_id' => 'required|string|exists:teams,id',
            'player_first_name' => 'required|string|max:100',
            'player_last_name' => 'required|string|max:100',
            'player_jersey_number' => [
                'required', 'integer', 'min:0', 'max:999',
                Rule::unique('players', 'player_jersey_number')->where('team_id', $request->input('team_id')),
            ],
            'paid' => 'boolean',
        ], [
            'player_jersey_number.unique' => 'That jersey number is already taken on this team.',
        ]);

        $player = Players::create([
            'team_id' => $v_data['team_id'],
            'player_first_name' => $v_data['player_first_name'],
            'player_last_name' => $v_data['player_last_name'],
            'player_jersey_number' => $v_data['player_jersey_number'],
            'paid' => $v_data['paid'] ?? false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Player successfully added!',
            'player' => $this->payload($player),
        ]);
    }

    public function updatePlayer(Request $request, Players $player)
    {
        $v_data = $request->validate([
            'player_first_name' => 'required|string|max:100',
            'player_last_name' => 'required|string|max:100',
            'player_jersey_number' => [
                'required', 'integer', 'min:0', 'max:999',
                Rule::unique('players', 'player_jersey_number')
                    ->where('team_id', $player->team_id)
                    ->ignore($player->id),
            ],
            'paid' => 'boolean',
        ], [
            'player_jersey_number.unique' => 'That jersey number is already taken on this team.',
        ]);

        $player->update([
            'player_first_name' => $v_data['player_first_name'],
            'player_last_name' => $v_data['player_last_name'],
            'player_jersey_number' => $v_data['player_jersey_number'],
            'paid' => $v_data['paid'] ?? false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Player successfully updated!',
            'player' => $this->payload($player),
        ]);
    }

    private function payload(Players $player): array
    {
        return [
            'id' => $player->id,
            'team_id' => $player->team_id,
            'player_first_name' => $player->player_first_name,
            'player_last_name' => $player->player_last_name,
            'player_jersey_number' => $player->player_jersey_number,
            'paid' => (bool) $player->paid,
        ];
    }
}
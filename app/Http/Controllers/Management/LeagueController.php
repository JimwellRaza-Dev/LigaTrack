<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Leagues;
use Illuminate\Http\Request;

class LeagueController extends Controller
{
    public function index()
    {
        $leagues = Leagues::where('management_id', auth()->id())
            ->latest()
            ->get()
            ->map(fn ($league) => $this->formatLeague($league))
            ->values();

        return view('Management.Leagues', compact('leagues'));
    }

    public function addLeague(Request $request)
    {
        $v_data = $request->validate([
            'league_name' => 'required|string|max:255',
        ]);

        $league = Leagues::create([
            'management_id' => auth()->id(),
            'league_name'   => $v_data['league_name'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'League added successfully!',
            'league'  => $this->formatLeague($league),
        ], 201);
    }

    private function formatLeague(Leagues $league): array
    {
        return [
            'id'            => $league->id,
            'league_name'   => $league->league_name,
            'date'          => $league->created_at->format('F j, Y'),
            'ongoing'        => $league->ongoing, 
            'teams_count'   => 0, 
            'players_count' => 0, 
        ];
    }
}
<?php

use App\Http\Controllers\Admin\CreateAccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Management\DivisionController;
use App\Http\Controllers\Management\LeagueController;
use App\Http\Controllers\Management\MatchController;
use App\Http\Controllers\Management\PlayerController;
use App\Http\Controllers\Management\TeamController;
use App\Models\Divisions;
use App\Models\Leagues;
use App\Models\Matches;
use App\Models\Players;
use App\Models\Teams;
use Illuminate\Support\Facades\Route;





Route::middleware(['guest'])->group(function () { 
    Route::get('/', function () {
        return view('Auth.Login');
    })->name('login');


    Route::post('/login', [LoginController::class, 'login']);
});



// ===============]           __  __            _   _              _____  ______  __  __  ______  _   _  _______        _____    ____   _    _  _______  ______   _____          [=============
// ===============]          |  \/  |    /\    | \ | |    /\      / ____||  ____||  \/  ||  ____|| \ | ||__   __|      |  __ \  / __ \ | |  | ||__   __||  ____| / ____|         [=============
// ===============]          | \  / |   /  \   |  \| |   /  \    | |  __ | |__   | \  / || |__   |  \| |   | |         | |__) || |  | || |  | |   | |   | |__   | (___           [=============
// ===============]          | |\/| |  / /\ \  | . ` |  / /\ \   | | |_ ||  __|  | |\/| ||  __|  | . ` |   | |         |  _  / | |  | || |  | |   | |   |  __|   \___ \          [=============
// ===============]          | |  | | / ____ \ | |\  | / ____ \  | |__| || |____ | |  | || |____ | |\  |   | |         | | \ \ | |__| || |__| |   | |   | |____  ____) |         [=============
// ===============]          |_|  |_|/_/    \_\|_| \_|/_/    \_\  \_____||______||_|  |_||______||_| \_|   |_|         |_|  \_\ \____/  \____/    |_|   |______||_____/          [=============



Route::middleware(['auth', 'role:Management'])->group(function () { 
    Route::get('/home', function () {
        return view('Management.Home');
    })->name('home');

    Route::get('/leagues', function () {
        return view('Management.Leagues');
    });

    Route::get('/scoreboard', function () {
        return view('Management.Scoreboard');
    });


    // DIVISION
    Route::post('/add_new_division', [DivisionController::class, 'addDivision']);
    Route::get('/divisions/{league_name}/{league_id}', function ($league_name, $league_id) {
        $league = Leagues::find($league_id);
        $divisions = Divisions::where('league_id', $league_id)->get();
        $teams = Teams::whereIn('division_id', $divisions->pluck('id'))->get();
        $players = Players::whereIn('team_id', $teams->pluck('id'))->get();

        return view('Management.Divisions', compact(
            'league',
            'divisions',
            'teams',
            'players'
        ));
    });

    // DIVISION DETAILS - TEAMS & MATCHES
    Route::post('/add_new_team',[TeamController::class, 'addTeam']);
    Route::post('/add_new_matches', [MatchController::class, 'addMatches']);
    Route::get('/division_details/{division_type}/{division_id}/{league_name}/{league_id}/', 
        function ( $division_type, $division_id, $league_name, $league_id) {

        $league = Leagues::find($league_id);
        $division = Divisions::find($division_id);
        $teams = Teams::where('division_id', $division->id)->get();
        $players = Players::wherein('team_id', $teams->pluck('id'))->get();
        $matches = Matches::where('division_id', $division->id)
            ->orderBy('scheduled_at')
            ->get()
            ->map->toListItem();

        return view('Management.Division_Details', compact(
            'league',
            'division',
            'teams',
            'players',
            'matches'
        ));
    });

    // TEAM - PLAYERS

    Route::post('/add_new_players', [PlayerController::class, 'addPlayers']);
    Route::post('/add_new_player', [PlayerController::class, 'addPlayer']);
    Route::put('/update_player/{player}', [PlayerController::class, 'updatePlayer']);

    Route::get('/{team_name}/{team_id}/{league_id}/{division_id}', 
        function ( $team_name, $team_id, $league_id, $division_id ) {

        $league = Leagues::find($league_id);
        $division = Divisions::find($division_id);
        $team = Teams::find($team_id);
        $players = Players::where('team_id', $team->id)->get();

        return view('Management.Team_Players_List', compact(
            'league',
            'division',
            'team',
            'players'
        ));
    });

    Route::get('/leagues', [LeagueController::class, 'index']);
    Route::post('/add_new_league', [LeagueController::class, 'addLeague']);




    Route::get('/lucky', function () {
        return view('Management.Lucky_Lottery_Picker');
    });
});







// ===============]                     _____   __  __  _____  _   _        _____    ____   _    _  _______  ______   _____          [=============
// ===============]              /\    |  __ \ |  \/  ||_   _|| \ | |      |  __ \  / __ \ | |  | ||__   __||  ____| / ____|         [=============
// ===============]             /  \   | |  | || \  / |  | |  |  \| |      | |__) || |  | || |  | |   | |   | |__   | (___           [=============
// ===============]            / /\ \  | |  | || |\/| |  | |  | . ` |      |  _  / | |  | || |  | |   | |   |  __|   \___ \          [=============
// ===============]           / ____ \ | |__| || |  | | _| |_ | |\  |      | | \ \ | |__| || |__| |   | |   | |____  ____) |         [=============
// ===============]          /_/    \_\|_____/ |_|  |_||_____||_| \_|      |_|  \_\ \____/  \____/    |_|   |______||_____/          [=============

Route::middleware(['auth', 'role:Admin'])->group(function () { 


    Route::get('/dashboard', function () {
        return view('Admin.Dashboard');
    })->name('dashboard');

    Route::get('/users', function () {
        return view('Admin.Users');
    });

    Route::post('/create_account', [CreateAccountController::class, 'createAccount']);
});
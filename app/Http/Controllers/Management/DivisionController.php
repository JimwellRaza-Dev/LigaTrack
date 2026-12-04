<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Divisions;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function addDivision(Request $request){

        $v_data = $request->validate([
            'league_id' => 'required|string|exists:leagues,id',
            'division_type' => ['required', Rule::in([
                'Junior/Senior',
                'Junior',
                'Senior',
                'Midget',
                'Mini-Midget'
            ])]
        ]);

        Divisions::create([
            'league_id' => $v_data['league_id'],
            'division_type' => $v_data['division_type']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Division successfully added!'
        ]);

    }
}

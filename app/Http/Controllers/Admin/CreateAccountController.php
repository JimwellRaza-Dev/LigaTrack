<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CreateAccountController extends Controller
{
    public function createAccount(Request $request){
        // v = validated
        $v_data = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|max:20',
        ]);

        $user = User::create([
            'name' => $v_data['username'],
            'email' => $v_data['email'],
            'password' => $v_data['password']
        ]);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Account Creation Failed!'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Account Created Successfully!'
        ], 201);

    }
}

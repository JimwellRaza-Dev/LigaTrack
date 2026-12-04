<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $v_data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $v_data['email'])
            ->select('id', 'email', 'password', 'role')
            ->first();

        if (!$user || !Hash::check($v_data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password!'
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->role === 'Management') {
            return response()->json([
                'success' => true,
                'url' => route('home')
            ]);
        } elseif ($user->role === 'Admin') {
            return response()->json([
                'success' => true,
                'url' => route('dashboard')
            ]);
        }

        Auth::logout();

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized account role!'
        ]);
    }
}

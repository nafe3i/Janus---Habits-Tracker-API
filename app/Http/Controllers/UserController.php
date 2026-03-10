<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    public function create(Request $request)
    {
        $valide = $request->validate([
            'name' => 'required|string',
            'email' => 'required|unique:users,email',
            'password' => 'required|string|min:8'
        ]);
        $user = User::create($valide);
        $token = $user->createToken('api_login');
        return response()->json(
            [
                'user' => $user,
                'token' => $token
            ]
        );
    }

    public function login(Request $request)
    {
        $valide = $request->validate([
            'email' => 'required|unique:users,email',
            'password' => 'required|string|min:8'
        ]);
        if (!User::where('email', $request->email)->first()) {
            return response()->json(
                [
                    'message' => 'email not fount'
                ]
            );
        }
    }
}

<?php

namespace App\Http\Controllers;

use Hash;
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
                "success" => true,
                "data" => [
                    'user' => $user,
                    'token' => $token
                ]
            ],
            201
        );
    }

    public function login(Request $request)
    {
        $valide = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);
        $user = User::where('email', $valide['email'])->first();

        if (!$user) {
            return response()->json(
                [
                    "success" => false,
                    'message' => 'email not fount'
                ],
                401
            );
        }
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                "success" => false,
                'message' => 'password incorrecte'
            ], 401);
        }
        $token = $user->createToken('login_token')->plainTextToken;
        return response()->json([
            'succes' => true,
            'user' => $user,
            'token' => $token,
            'message' => 'login'
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        // $request->user()->tokens()->delete();
        return response()->json([
            "success" => true,
            "data" => null,
            'message' => 'logout succes'
        ], 200);
    }
    public function user(Request $request)
    {
        return response()->json([
            "success" => true,
            "data" => $request->user(),
            "message" => "Utilisateur récupéré"
        ], 200);
    }
}

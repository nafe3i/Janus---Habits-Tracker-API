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
                'user' => $user,
                'token' => $token
            ]
        );
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $valide = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);
        if (!$user) {
            return response()->json(
                [
                    'message' => 'email not fount'
                ],
                404
            );
        }
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'password incorrecte'], 404);
        }
        $token = $user->createToken('login_token');
        return response()->json(['user'=>$user,'token'=>$token,'message'=>'login']);
    }
}

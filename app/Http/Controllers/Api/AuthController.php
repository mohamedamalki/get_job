<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validate = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create($validate);
        $token = $user->createToken('auth_token')->plainTextToken ;
        return response()->json([
            'message' => 'user registred successfully',
            'user' => $user ,
            'access_token' => $token ,
        ], 201);
    }
    public function login(Request $request) {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($validated['password'], $user->password )) {
            return response()->json([
                'message' => 'invalid email or password'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken ;
        return response()->json([
            'message' => 'login successfully',
            'user' => $user ,
            'access_token' => $token ,
        ], 201);

    }
    public function profile(Request $request) {
        return response()->json([
            'user' => $request->user()
        ]);
    }
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'logged out successfully'
        ]);
    }
}

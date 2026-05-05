<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ]);
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        return response()->json([
            'user' => $user,
        ], 201);
    }

    public function login(Request $request) {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
       $user = User::where('email', $data['email'])->first();
        if (!$user || !password_verify($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }
      $token = $user->createToken($user->email)->plainTextToken;
        return response()->json([
            "message" => "User logined in success",
            "user" => $user,
            "token" => $token,
        ], 200);
    }

    public function logout(Request $request){
        // $request->user()->tokens()->delete();//remove all tokens
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            "message" => "User logined out success",
        ], 200);
    }

    //!Test
    public function profile(Request $request){
        return response()->json([
            "user" => $request->user(),
        ], 200);
    }


}

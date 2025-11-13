<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $val = Validator::make($request->all(), [
            'username' => "required|max:10",
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        if ($val->fails()) {
            return response()->json([
                'message' => 'invalid fields',
                "errors" => $val->errors()
            ], 422);
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'otp' => null
        ]);

        Auth::login($user);

        return response()->json([
            'message' => 'user registered succesfully',
            'user' => $user,
        ]);
    }

    public function login(Request $request)
    {
        $val = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($val->fails()) {
            return response()->json([
                'message' => 'invalid fields',
                "errors" => $val->errors()
            ], 422);
        }

        if (!Auth::attempt($request->only('username', 'password'))) {
            return response()->json([
                "message" => "User dengan username {$request->username} tidak ditemukan atau password salah."
            ], 404);
        }

        $user = Auth::user();

        $token = $user->createToken('koentji')->plainTextToken;

        return response()->json([
            'message' => 'User berhasil login.',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ],
            'token' => $token
        ], 200);
    }


    public function logout()
    {
        Auth::user()->tokens()->delete();

        return response()->json([
            "message" => "user logged out succesfully"
        ]);
    }
}

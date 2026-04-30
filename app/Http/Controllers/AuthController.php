<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validator = Validator::make($request->all(), [
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "required|string|min:8",
        ]);

        if($validator->fails()) {
            return response()->json([
                $validator->errors()
            ],422);
        }

        $user = User::create([
          "name" => $request->name,
          "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => "member",
        ]);

        return response()->json([
            "message" => "Akun berhasil Dibuat default akun adalah member",
            "user" => $user
        ],201);
    }

    public function login(Request $request) {
        $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        $user = User::where("email",$request->email)->first();

       if(!$user || !Hash::check($request->password,$user->password)) {
           return response()->json([
               "message" => "login kamu gagal",
            ],401);
       }

       $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json([
            "access_token" => $token,
            "type_token" => "Bearer",
        ],200);

    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
          "message" => "token telah berhasil di hapus dan anda telah logout"
        ],200);
    }
}

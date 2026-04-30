<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller{

    public function index() {
        $user = User::select("name","email","id","role","must_change_password","created_at")->latest()->paginate(15);

        return UserResource::collection($user);
    }

    public function show(User $user) {
       return new UserResource($user);
    }

    public function store(Request $request,User $user) {
        $validate = $request->validate([
          "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email," . $user->id,
            "password" => "required|string|min:8",
            "role" => "required|in:admin,pm,member",
        ]);

        $user = User::create([
           "name" => $validate["name"],
            "email" => $validate["email"],
            "password" => Hash::make($validate["password"]),
            "role" => $validate['role'],
            "must_change_password" => true,
        ]);

        return new UserResource($user);
    }

    public function update(Request $request,User $user) {
        $validate = $request->validate([
          "name" => "sometimes|string|max:255",
          "email" => "sometimes|email|unique:users,email," . $user->id,
          "password" => "sometimes|nullable|min:8",
          "role" => "sometimes",
        ]);

        if(!empty($validate["password"])) {
            $validate["password"] = Hash::make($validate["password"]);
        }else {
           unset($validate["password"]);
        }

        $user->update($validate);

        return new UserResource($user);
    }

    public function destroy(User $user) {

        $user->tokens()->delete();

        $user->delete();

        return response()->json([
            "message" => "User berhasil dihapusi berserta tokenny"
        ]);
    }
}

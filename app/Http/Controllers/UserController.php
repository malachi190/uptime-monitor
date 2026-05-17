<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function createUser(Request $request)
    {
        $validated = $request->validate([
            "name" => "required",
            "email" => "required",
            "password" => "required"
        ]);

        $user = User::create([
            "name" => $validated['name'],
            "email" => $validated['email'],
            "password" => Hash::make($validated['password'])
        ]);

        return response()->json([
            "status" => true,
            "user" => $user
        ], 200);
    }


    public function authenticateUser(Request $request)
    {
        $validated = $request->validate([
            "email" => "required",
            "password" => "required"
        ]);

        $user = User::whereEmail($validated['email'])->first();

        if (!$user) {
            return response()->json(["status" => false, "message" => "User not found"], 404);
        }

        if (!Hash::check($validated['password'], $user->password)) {
            return response()->json(["status" => false, "message" => "Invalid password"], 400);
        }

        $token = $user->createToken("session")->plainTextToken;


        return response()->json([ 
            "status" => true,
            "token" => $token
        ], 200);
    }
}

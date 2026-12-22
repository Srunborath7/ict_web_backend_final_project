<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponseTrait;
    public function login(Request $req)
    {
        $req->validate([
            'email' => "required|email",
            'password' => 'required'
        ]);
        $user = User::where('email', $req->email)->first();
        if (!$user){
            return $this->notFoundResponse("No found user");
        }
        if(!Hash::check($req->password, $user->password)){
            return $this->notFoundResponse("Invalid password");
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        $cookie = cookie(
            "auth_token",
            $token,
            60 * 24,
            null,
            true,
            true,
            false,
            "Strict"
        );


        return response()->json([
            'message' => "Login Successfully!",
            'data' => $user,
            "token" => $token
        ],200)->withCookie($cookie);
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,_id',
            'password' => 'required|confirmed',
            'role' => 'required|in:admin,user'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return response()->json([
            'message' => "User created successfully",
            'data' => $user
        ], 201);
    }
    public function logout(Request $req){
        $user = $req->user();

        if ($user) {
            $user->tokens()->delete(); // delete all tokens
        }
        $cookie = Cookie::forget("auth_token");
        return response()->json([
            'message' => "Logout successful"
        ], 200)->withCookie($cookie);
    }
    public function me(Request $req){
        $user = $req->user();
        return response()->json([
            'message' => "Get user info successfully",
            'data' => $user
        ], 200);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

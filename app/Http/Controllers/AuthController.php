<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

// Autentikasi JWT: register, login, me, logout
class AuthController extends Controller
{
    // POST /api/auth/register  (public)
    public function register(RegisterRequest $request)
    {
        // Role tidak dibaca dari request, jadi pengguna baru selalu 'user' (default di migration).
        // Akun creator hanya dibuat lewat seeder.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // di-hash otomatis oleh cast 'hashed'
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => new UserResource($user->refresh()),
        ], 201);
    }

    // POST /api/auth/login  (public)
    public function login(LoginRequest $request)
    {
        // attempt() mengecek email + password, lalu mengembalikan token JWT (atau false)
        $token = auth('api')->attempt($request->only('email', 'password'));

        if (! $token) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        return response()->json([
            'message' => 'Login successfully',
            'user' => new UserResource(auth('api')->user()),
            'token' => $token,
        ]);
    }

    // GET /api/auth/me  (protected)
    public function me()
    {
        return response()->json(['user' => new UserResource(auth('api')->user())]);
    }

    // POST /api/auth/logout  (protected)
    public function logout()
    {
        // Token yang sedang dipakai masuk blacklist, jadi tidak bisa dipakai lagi.
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/auth/register
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Cek email / username sudah dipakai atau belum -> 409 Conflict
        if (User::where('email', $data['email'])->exists()) {
            return response()->json(['message' => 'Email sudah terdaftar'], 409);
        }
        if (User::where('username', $data['username'])->exists()) {
            return response()->json(['message' => 'Username sudah dipakai'], 409);
        }

        $user = User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']), // password di-hash
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user'    => $user->only(['id', 'name', 'username', 'email']),
        ], 201);
    }

    // POST /api/auth/login
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message'      => 'Login berhasil',
            'token_type'   => 'Bearer',
            'access_token' => $token,
            'user'         => $user->only(['id', 'name', 'username', 'email']),
        ]);
    }

    // GET /api/auth/me
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->only(['id', 'name', 'username', 'email']));
    }

    // POST /api/auth/logout
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}

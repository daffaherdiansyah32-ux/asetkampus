<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiTokenRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class ApiTokenController extends Controller
{
    public function store(ApiTokenRequest $request)
    {
        $validated = $request->validated();
        $user = User::where('email', Str::lower($validated['email']))->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return ApiResponse::error('Email atau kata sandi tidak sesuai.', 401);
        }

        if (! $user->isAdmin() && ! $user->isPeminjam()) {
            return ApiResponse::error('Akun tidak memiliki role yang diizinkan.', 403);
        }

        $token = $user->createToken('asetkampus-api')->plainTextToken;

        return ApiResponse::success('Token berhasil dibuat.', [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => (new UserResource($user))->resolve($request),
        ], 201);
    }

    public function destroy(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        if (! $token instanceof PersonalAccessToken) {
            return ApiResponse::error('Logout API memerlukan token Bearer.', 422);
        }

        if (! $token->delete()) {
            return ApiResponse::error('Token gagal dicabut.', 500);
        }

        return ApiResponse::success('Token berhasil dicabut.');
    }
}

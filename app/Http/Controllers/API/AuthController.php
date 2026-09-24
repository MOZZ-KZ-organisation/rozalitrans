<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create(
            $request->safe()->except(['role'])
        );

        $user->assignRole(
            $request->input('role')
        );

        $token = $user->createToken('Mobile App');

        return new JsonResponse([
            'token' => $token->plainTextToken,
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()
            ->where('phone', $request->input('phone'))
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'phone' => 'The provided credentials are incorrect.',
            ]);
        }

        $token = $user->createToken('Mobile App');

        return new JsonResponse([
            'token' => $token->plainTextToken,
        ]);
    }

    public function profile(): UserResource
    {
        $user = Auth::user();

        return new UserResource($user);
    }
}

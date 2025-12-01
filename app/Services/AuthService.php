<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Services\TokenService;
use App\DTO\Responses\UserResource;

class AuthService
{
    protected $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    public function attemptLogin(string $email, string $password): array
    {
        $credentials = ['email' => $email, 'password' => $password];

        if (!Auth::attempt($credentials)) {
            return [
                'success' => false,
                'data' => null
            ];
        }

        $user = Auth::user();
        $tokenData = $this->tokenService->createToken($user);

        return [
            'success' => true,
            'data' => [
                'access_token' => $tokenData['access_token'],
                'token_type'   => $tokenData['token_type'],
                'expires_at'   => $tokenData['expires_at'],
                'user'         => new UserResource($user),
            ]
        ];
    }
}

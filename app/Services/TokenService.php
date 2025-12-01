<?php

namespace App\Services;

class TokenService
{
    public function createToken($user): array
    {
        $tokenResult = $user->createToken('API Token');
        $token       = $tokenResult->accessToken;
        $expiresAt   = $tokenResult->token->expires_at;

        return [
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'expires_at'   => $expiresAt,
        ];
    }
}

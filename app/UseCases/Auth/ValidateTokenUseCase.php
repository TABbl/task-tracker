<?php

namespace App\UseCases\Auth;

use App\UseCases\Auth\DTOs\ValidateTokenInputDTO;
use Exception;
use Laravel\Sanctum\PersonalAccessToken;

class ValidateTokenUseCase
{
    /**
     * @throws Exception
     */
    public function execute(ValidateTokenInputDTO $dto): array
    {
        $token = $dto->getBearerToken();
        if (empty($token)) {
            throw new Exception('invalid token');
        }
        $accessToken = PersonalAccessToken::findToken($token);
        if (!$accessToken) {
            throw new Exception('invalid token');
        }
        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            throw new Exception('token expired');
        }
        return [
            'user_id' => $accessToken->tokenable_id,
        ];
    }
}

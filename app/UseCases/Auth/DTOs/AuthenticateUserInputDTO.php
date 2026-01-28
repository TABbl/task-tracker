<?php

namespace App\UseCases\Auth\DTOs;

use Illuminate\Http\Request;

class AuthenticateUserInputDTO
{
    public function __construct(protected string $email, protected int $authCode)
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAuthCode(): int
    {
        return $this->authCode;
    }

    public static function fromRequest(Request $request): AuthenticateUserInputDTO
    {
        $data = $request->validated();
        return new AuthenticateUserInputDTO($data['email'], $data['auth_code']);
    }
}

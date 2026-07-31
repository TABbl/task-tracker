<?php

namespace App\UseCases\Auth\DTOs;

use Illuminate\Http\Request;

class ValidateTokenInputDTO
{
    public function __construct(protected string $bearerToken) {}

    public function getBearerToken(): string
    {
        return $this->bearerToken;
    }

    public static function fromRequest(Request $request): ValidateTokenInputDTO
    {
        return new ValidateTokenInputDTO($request->bearerToken() ?? '');
    }
}

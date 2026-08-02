<?php

namespace App\UseCases\Registrations\DTOs;

use App\Models\User;

class RegisterUserDTO
{
    public function __construct(protected User $user, protected string $token) {}

    public function getUser(): User
    {
        return $this->user;
    }

    public function getToken(): string
    {
        return $this->token;
    }
}

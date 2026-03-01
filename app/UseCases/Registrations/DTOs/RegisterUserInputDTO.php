<?php

namespace App\UseCases\Registrations\DTOs;

use App\Enums\Users\UserRoleEnum;

class RegisterUserInputDTO
{
    public function __construct(
        protected readonly string $firstName,
        protected readonly string $lastName,
        protected readonly string $email,
        protected readonly UserRoleEnum $role,
    ) {}

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): UserRoleEnum
    {
        return $this->role;
    }
}

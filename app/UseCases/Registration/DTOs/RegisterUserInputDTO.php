<?php

namespace App\UseCases\Registration\DTOs;

use App\Enums\Users\UserRoleEnum;

class RegisterUserInputDTO
{
    public function __construct(
        protected readonly string $firstName,
        protected readonly string $lastName,
        protected readonly string $email,
        // TODO: remove password and add generate and send auth code in use case
        protected readonly string $password,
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

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getRole(): UserRoleEnum
    {
        return $this->role;
    }
}

<?php

namespace App\UseCases\Auth\RegisterUser\DTOs;

class RegisterUserInputDTO
{
    public function __construct(
        protected readonly string $firstName,
        protected readonly string $lastName,
        protected readonly string $email,
        protected readonly string $password,
        protected readonly ?int $role = null,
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
    public function getRole(): ?int
    {
        return $this->role;
    }
}

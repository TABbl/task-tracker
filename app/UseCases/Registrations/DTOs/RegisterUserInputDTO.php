<?php

namespace App\UseCases\Registrations\DTOs;

use App\Enums\Users\UserRoleEnum;
use Illuminate\Http\Request;

class RegisterUserInputDTO
{
    public function __construct(
        protected readonly string $firstName,
        protected readonly string $lastName,
        protected readonly string $email,
        // TODO: extract team logic (role) out of here soon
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

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['first_name'], $data['last_name'], $data['email'], UserRoleEnum::ADMIN);
    }
}

<?php

namespace App\UseCases\Registrations\DTOs;

use App\Enums\Users\UserRoleEnum;
use Illuminate\Http\Request;

class RegisterTeamAndAdminInputDTO
{
    public function __construct(
        protected readonly string $firstName,
        protected readonly string $lastName,
        protected readonly string $email,
        protected readonly string $teamName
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

    public function getTeamName(): string
    {
        return $this->teamName;
    }

    public static function fromRequest(Request $request): RegisterTeamAndAdminInputDTO
    {
        $data = $request->validated();

        return new RegisterTeamAndAdminInputDTO(
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['team_name']
        );
    }
}

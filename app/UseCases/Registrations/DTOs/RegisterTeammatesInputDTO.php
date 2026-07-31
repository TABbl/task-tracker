<?php

namespace App\UseCases\Registrations\DTOs;

use App\Enums\Users\UserRoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RegisterTeammatesInputDTO
{
    public function __construct(
        protected readonly Collection $users,
    ) {}

    public function getUsers(): Collection
    {
        return $this->users;
    }

    public static function fromRequest(Request $request): RegisterTeammatesInputDTO
    {
        $data = $request->validated();
        $registerUsersDTOs = collect();
        foreach ($data['users'] as $userData) {
            $registerUsersDTOs->push(new RegisterUserInputDTO(
                $userData['first_name'],
                $userData['last_name'],
                $userData['email'],
                UserRoleEnum::fromName($userData['role'])
            ));
        }

        return new RegisterTeammatesInputDTO($registerUsersDTOs);
    }
}

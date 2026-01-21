<?php

namespace App\UseCases\Auth\RegisterUser;

use App\Enums\Users\UserRoleEnum;
use App\Models\Team;
use App\Models\User;
use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;

class RegisterUserUseCase
{
    public function execute(RegisterUserInputDTO $dto, Team $team, UserRoleEnum $role): User
    {
        $user = User::create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'email' => $dto->getEmail(),
            'password' => $dto->getPassword(),
            'role' => $role->value,
            'team_id' => $team->id,
        ]);
        return $user;
    }
}

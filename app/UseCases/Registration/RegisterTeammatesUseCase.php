<?php

namespace App\UseCases\Registration;

use App\Enums\Users\UserRoleEnum;
use App\Models\Team;
use App\Models\User;
use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;
use App\UseCases\Registration\DTOs\RegisterTeammatesInputDTO;

class RegisterTeammatesUseCase
{
    public function execute(RegisterTeammatesInputDTO $dto, Team $team): void
    {
        $batchInsertUsers = [];
        /** @var RegisterUserInputDTO $registerUserDTO */
        foreach ($dto as $registerUserDTO) {
            $batchInsertUsers[] = [
                'first_name' => $registerUserDTO->getFirstName(),
                'last_name' => $registerUserDTO->getLastName(),
                'email' => $registerUserDTO->getEmail(),
                'password' => $registerUserDTO->getPassword(),
                'role' => $registerUserDTO->getRole(),
                'team_id' => $team->id,
            ];
        }
        User::insert($batchInsertUsers);
    }
}

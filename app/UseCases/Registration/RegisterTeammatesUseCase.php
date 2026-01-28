<?php

namespace App\UseCases\Registration;

use App\Models\Team;
use App\Models\User;
use App\UseCases\Registration\DTOs\RegisterTeammatesInputDTO;
use App\UseCases\Registration\DTOs\RegisterUserInputDTO;

class RegisterTeammatesUseCase
{
    public function execute(RegisterTeammatesInputDTO $dto, Team $team): void
    {
        $batchInsertUsers = [];
        /** @var RegisterUserInputDTO $registerUserDTO */
        foreach ($dto->getUsers() as $registerUserDTO) {
            $batchInsertUsers[] = [
                'first_name' => $registerUserDTO->getFirstName(),
                'last_name' => $registerUserDTO->getLastName(),
                'email' => $registerUserDTO->getEmail(),
                // TODO: remove password and add send multi mail with auth_codes
                //'password' => $registerUserDTO->getPassword(),
                'role' => $registerUserDTO->getRole()->value,
                'team_id' => $team->id,
            ];
        }
        User::insert($batchInsertUsers);
    }
}

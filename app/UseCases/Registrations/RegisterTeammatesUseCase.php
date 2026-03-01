<?php

namespace App\UseCases\Registrations;

use App\Models\Teams\Team;
use App\Models\User;
use App\UseCases\Registrations\DTOs\RegisterTeammatesInputDTO;
use App\UseCases\Registrations\DTOs\RegisterUserInputDTO;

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
                'role' => $registerUserDTO->getRole()->value,
                'team_id' => $team->id,
            ];
        }
        User::insert($batchInsertUsers);
    }
}

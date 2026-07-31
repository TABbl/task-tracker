<?php

namespace App\UseCases\Registrations;

use App\Enums\Users\UserRoleEnum;
use App\Models\Teams\Team;
use App\Models\User;
use App\UseCases\Registrations\DTOs\RegisterTeamAndAdminInputDTO;
use App\UseCases\Registrations\DTOs\TeamAndAdminDTO;

class RegisterTeamAndAdminUseCase
{
    public function execute(RegisterTeamAndAdminInputDTO $dto): TeamAndAdminDTO
    {
        $team = Team::create(['name' => $dto->getTeamName()]);
        $teamAdmin = User::create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'email' => $dto->getEmail(),
            'role' => UserRoleEnum::ADMIN->value,
            'team_id' => $team->id,
        ]);

        return new TeamAndAdminDTO($team, $teamAdmin);
    }
}

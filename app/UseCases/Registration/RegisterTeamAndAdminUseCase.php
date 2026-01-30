<?php

namespace App\UseCases\Registration;

use App\Enums\Users\UserRoleEnum;
use App\Models\Team;
use App\Models\User;
use App\UseCases\Registration\DTOs\RegisterTeamAndAdminInputDTO;
use App\UseCases\Registration\DTOs\TeamAndAdminDTO;

class RegisterTeamAndAdminUseCase
{
    public function execute(RegisterTeamAndAdminInputDTO $dto): TeamAndAdminDTO
    {
        $team = Team::create(['name'=> $dto->getTeamName()]);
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

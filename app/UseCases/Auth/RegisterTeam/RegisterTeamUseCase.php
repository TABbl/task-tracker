<?php

namespace App\UseCases\Auth\RegisterTeam;

use App\Enums\Users\UserRoleEnum;
use App\Models\Team;

use App\UseCases\Auth\RegisterTeam\DTOs\RegisterTeamInputDTO;

class RegisterTeamUseCase
{
    public function execute(RegisterTeamInputDTO $dto): Team
    {
        $team = Team::create(['name'=> $dto->getTeamName()]);
        return $team;
    }
}

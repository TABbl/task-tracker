<?php

namespace App\UseCases\Teams;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use App\UseCases\Teams\DTOs\CreateTeamInputDTO;
use Illuminate\Support\Facades\DB;

class CreateTeamUseCase
{
    public function execute(User $user, CreateTeamInputDTO $dto): Team
    {
        return DB::transaction(function () use ($user, $dto) {
            $team = Team::create(['name' => $dto->getTeamName()]);
            TeamUser::create(['user_id' => $user->id, 'team_id' => $team->id, 'role' => TeamUserRoleEnum::ADMIN->value]);
            return $team;
        });
    }
}

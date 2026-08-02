<?php

namespace App\UseCases\Teams;

use App\Enums\Users\UserRoleEnum;
use App\Models\Teams\Team;
use App\Models\User;
use App\UseCases\Teams\DTOs\CreateTeamInputDTO;
use Illuminate\Support\Facades\DB;

class CreateTeamUseCase
{
    public function execute(User $user, CreateTeamInputDTO $dto): Team
    {
        return DB::transaction(function () use ($user, $dto) {
            $team = Team::create(['name' => $dto->getTeamName()]);
            // TODO: add new logic about teams and users
            $user->update(['team_id' => $team->id, 'role' => UserRoleEnum::ADMIN->value]);
            return $team;
        });
    }
}

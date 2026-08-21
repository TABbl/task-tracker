<?php

namespace App\UseCases\Teams;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use Illuminate\Support\Collection;

class GetTeamUsersUseCase
{
    public function execute(User $user, Team $team): Collection
    {
        $userRoleInTeam = TeamUser::where('team_id', $team->id)->where('user_id', $user->id)->first()->role;
        $isIncludeArchivedUsers = $userRoleInTeam === TeamUserRoleEnum::ADMIN || $userRoleInTeam === TeamUserRoleEnum::MANAGER;
        $teamUsers = $team->teamUsers()->with('user')
            ->when($isIncludeArchivedUsers, fn ($query) => $query->withTrashed())->get();
        return $teamUsers->map(fn (TeamUser $teamUser) => [
            'id' => $teamUser->id,
            'user_id' => $teamUser->user_id,
            'role' => $teamUser->role,
            'is_archived' => $teamUser->deleted_at !== null,
            'user' => $teamUser->user,
        ]);
    }
}

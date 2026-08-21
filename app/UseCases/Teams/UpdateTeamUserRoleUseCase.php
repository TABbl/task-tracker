<?php

namespace App\UseCases\Teams;

use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use App\UseCases\Teams\DTOs\UpdateTeamUserRoleInputDTO;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UpdateTeamUserRoleUseCase
{
    public function execute(Team $team, User $user, User $authUser, UpdateTeamUserRoleInputDTO $dto): void
    {
        if ($user->id === $authUser->id) {
            throw new AccessDeniedHttpException('You cannot change your own role');
        }
        $teamUser = TeamUser::where('team_id', $team->id)->where('user_id', $user->id)->first();
        if (is_null($teamUser)) {
            throw new NotFoundHttpException();
        }
        $teamUser->update(['role' => $dto->getRole()]);
    }
}

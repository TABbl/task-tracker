<?php

namespace App\UseCases\Teams;

use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ArchivingTeamUserUseCase
{
    public function execute(Team $team, User $user): void
    {
        $teamUser = TeamUser::where('team_id', $team->id)->where('user_id', $user->id)->first();
        if (is_null($teamUser)) {
            throw new NotFoundHttpException();
        }
        $teamUser->delete();
    }
}

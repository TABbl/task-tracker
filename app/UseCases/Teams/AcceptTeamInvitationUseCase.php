<?php

namespace App\UseCases\Teams;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Teams\TeamUser;
use App\Models\User;
use App\UseCases\Teams\DTOs\AcceptTeamInvitationInputDTO;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AcceptTeamInvitationUseCase
{
    public function execute(User $user, AcceptTeamInvitationInputDTO $dto): void
    {
        $tokenHash = hash('sha256', $dto->getToken());
        $invitation = DB::table('team_invitations')->where('token', $tokenHash)->whereNull('used_at')
            ->where('expires_at', '>', now())->first();
        if (is_null($invitation)) {
            throw new NotFoundHttpException();
        }
        if (strtolower($invitation->email) !== strtolower($user->email)) {
            throw new AccessDeniedHttpException();
        }
        DB::transaction(function () use ($user, $invitation) {
            // TODO: TeamUser now uses SoftDeletes, so this check ignores archived memberships:
            // instead of restoring the archived row, a new one is created, which may lead to
            // duplicate (team_id, user_id) rows. Review: restore archived membership or keep as is.
            $alreadyInTeam = TeamUser::query()->where('team_id', $invitation->team_id)
                ->where('user_id', $user->id)->exists();
            if (!$alreadyInTeam) {
                TeamUser::create([
                    'team_id' => $invitation->team_id,
                    'user_id' => $user->id,
                    'role' => TeamUserRoleEnum::MEMBER->value,
                ]);
            }
            DB::table('team_invitations')->where('id', $invitation->id)->update(['used_at' => now()]);
        });
    }
}

<?php

namespace App\UseCases\Teams;

use App\Jobs\SendTeamInvitationEmailJob;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\UseCases\Registrations\DTOs\InviteTeammatesInputDTO;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InviteTeammatesUseCase
{
    public function execute(InviteTeammatesInputDTO $dto, Team $team): void
    {
        DB::transaction(function () use ($dto, $team) {
            $emails = $dto->getEmails();
            $now = now()->toImmutable();
            $alreadyInTeam = $this->getEmailsAlreadyInTeam($emails, $team);
            $filteredEmails = array_diff($emails, $alreadyInTeam);
            $hasActiveInvite = $this->getEmailsWithActiveInvite($filteredEmails, $team);
            $filteredEmails = array_diff($filteredEmails, $hasActiveInvite);
            if (empty($filteredEmails)) {
                return;
            }
            $batchInsertArr = [];
            foreach ($filteredEmails as $email) {
                do {
                    $token = Str::random(40);
                    $tokenHash = hash('sha256', $token);
                    $isTokenExists = in_array($tokenHash, array_column($batchInsertArr, 'token'))
                        || DB::table('team_invitations')->where('token', $tokenHash)->exists();
                } while ($isTokenExists);
                $batchInsertArr[] = [
                    'email' => $email,
                    'token' => $tokenHash,
                    'team_id' => $team->id,
                    'expires_at' => $now->addDays(2),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                SendTeamInvitationEmailJob::dispatch($email, $token, $team->name);
            }
            DB::table('team_invitations')->upsert(
                $batchInsertArr,
                ['team_id', 'email'],
                ['token', 'expires_at', 'updated_at']
            );
        });
    }

    private function getEmailsAlreadyInTeam(array $emails, Team $team): array
    {
        // TODO: TeamUser now uses SoftDeletes, so archived members are not filtered out here
        // and can be invited again. Review whether re-inviting archived members is intended.
        return TeamUser::query()
            ->join('users', 'users.id', '=', 'team_users.user_id')
            ->where('team_users.team_id', $team->id)
            ->whereIn('users.email', $emails)
            ->pluck('users.email')
            ->toArray();
    }

    private function getEmailsWithActiveInvite(array $emails, Team $team): array
    {
        return DB::table('team_invitations')
            ->where('team_id', $team->id)
            ->whereIn('email', $emails)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->pluck('email')
            ->toArray();
    }
}

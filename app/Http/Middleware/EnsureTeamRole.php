<?php

namespace App\Http\Middleware;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeamRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var User|null $user */
        $user = $request->user();
        abort_if(!$user, 403, 'Unauthorized access');

        $team = $request->route('team');
        $team = $team instanceof Team ? $team : Team::findOrFail($team);

        $roleValues = array_map(
            fn (string $role) => TeamUserRoleEnum::getValueByName(strtoupper($role)),
            $roles
        );

        // TODO: TeamUser now uses SoftDeletes, so archived members are excluded from this
        // check and lose role-based access. Review whether this behavior is intended.
        abort_unless(
            TeamUser::where('team_id', $team->id)
                ->where('user_id', $user->id)
                ->whereIn('role', $roleValues)
                ->exists(),
            403,
            'Access denied, roles required: '.implode(', ', $roles)
        );

        return $next($request);
    }
}
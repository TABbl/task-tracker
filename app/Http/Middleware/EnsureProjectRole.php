<?php

namespace App\Http\Middleware;

use App\Enums\Projects\ProjectUserRoleEnum;
use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProjectRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var User|null $user */
        $user = $request->user();
        abort_if(!$user, 403, 'Unauthorized access');

        $project = $request->route('project');
        $project = $project instanceof Project ? $project : Project::findOrFail($project);

        $roleValues = array_map(
            fn (string $role) => ProjectUserRoleEnum::getValueByName(strtoupper($role)),
            $roles
        );

        abort_unless(
            ProjectUser::where('project_id', $project->id)
                ->where('user_id', $user->id)
                ->whereIn('role', $roleValues)
                ->exists(),
            403,
            'Access denied, roles required: '.implode(', ', $roles)
        );

        return $next($request);
    }
}
<?php

namespace App\UseCases\Projects;

use App\Enums\Projects\ProjectUserRoleEnum;
use App\Enums\Teams\TeamUserRoleEnum;
use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\Models\User;
use App\UseCases\Projects\DTOs\AddProjectInputDTO;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AddProjectUseCase
{
    public function execute(User $user, Team $team, AddProjectInputDTO $dto): Project
    {
        return DB::transaction(function () use ($user, $team, $dto) {
            $canUserControlProject = TeamUser::query()->where('user_id', $user->id)->where('team_id', $team->id)
                ->whereIn('role', [TeamUserRoleEnum::ADMIN->value, TeamUserRoleEnum::MANAGER->value])->exists();
            if (!$canUserControlProject) {
                throw new AccessDeniedHttpException;
            }
            $project = Project::create(['name' => $dto->getName(), 'team_id' => $team->id]);
            ProjectUser::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'role' => ProjectUserRoleEnum::ADMIN->value,
            ]);
            return $project;
        });
    }
}

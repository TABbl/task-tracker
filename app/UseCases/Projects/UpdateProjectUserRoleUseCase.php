<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\Models\User;
use App\UseCases\Projects\DTOs\UpdateProjectUserRoleInputDTO;

class UpdateProjectUserRoleUseCase
{
    public function execute(Project $project, User $user, UpdateProjectUserRoleInputDTO $dto): void
    {
        ProjectUser::where('project_id', $project->id)->where('user_id', $user->id)->update(['role' => $dto->getRole()]);
    }
}

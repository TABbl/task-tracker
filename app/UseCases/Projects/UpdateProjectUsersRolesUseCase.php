<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\UseCases\Projects\DTOs\UpdateProjectUsersRolesInputDTO;

class UpdateProjectUsersRolesUseCase
{
    public function execute(Project $project, UpdateProjectUsersRolesInputDTO $dto): void
    {
        $rolesByUserIds = $dto->getRolesByUserIds();
        $existingProjectUsersByUsersIds = ProjectUser::where('project_id', $project->id)
            ->whereIn('user_id', array_keys($rolesByUserIds))->get();
        $now = now()->toImmutable();
        $batchUpdateArr = [];
        foreach ($existingProjectUsersByUsersIds as $existingProjectUser) {
            $projectUserAttributes = $existingProjectUser->getAttributes();
            $projectUserAttributes['role'] = $rolesByUserIds[$existingProjectUser->user_id];
            $projectUserAttributes['updated_at'] = $now;
            $batchUpdateArr[] = $projectUserAttributes;
        }
        if (!empty($batchUpdateArr)) {
            ProjectUser::upsert($batchUpdateArr, ['id'], ['role', 'updated_at']);
        }
    }
}

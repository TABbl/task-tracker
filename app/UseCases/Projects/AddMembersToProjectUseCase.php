<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\UseCases\Projects\DTOs\AddMembersToProjectInputDTO;

class AddMembersToProjectUseCase
{
    public function execute(Project $project, AddMembersToProjectInputDTO $dto): void
    {
        $batchInsertIds = [];
        foreach ($dto->getUsersIds() as $userId) {
            $batchInsertIds[] = [
                'user_id' => $userId,
                'project_id' => $project->id,
            ];
        }
        ProjectUser::insert($batchInsertIds);
    }
}

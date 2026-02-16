<?php

namespace App\UseCases\Project;

use App\Models\ProjectUser;
use App\UseCases\Project\DTOs\AddMembersToProjectInputDTO;
use App\Models\Project;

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

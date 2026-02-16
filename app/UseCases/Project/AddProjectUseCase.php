<?php

namespace App\UseCases\Project;

use App\Models\Project;
use App\Models\ProjectUser;
use App\UseCases\Project\DTOs\AddProjectInputDTO;

class AddProjectUseCase
{
    public function execute(AddProjectInputDTO $dto): Project
    {
        $project = Project::create(['name' => $dto->getName()]);
        $batchInsertIdsAndRoles = [];
        $now = now();
        foreach ($dto->getUserIdsAndRoles() as $userData) {
            $batchInsertIdsAndRoles[] = [
                'user_id' => $userData->id,
                'project_id' => $project->id,
                'role' => $userData['role']->value,
                'created_at' => $now,
                'updated_at' => $now
            ];
        }
        ProjectUser::insert($batchInsertIdsAndRoles);
        return $project;
    }
}

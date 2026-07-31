<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\UseCases\Projects\DTOs\AddProjectInputDTO;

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
                'updated_at' => $now,
            ];
        }
        ProjectUser::insert($batchInsertIdsAndRoles);

        return $project;
    }
}

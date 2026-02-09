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
        //TODO posmotret pro attach()
        foreach ($dto->getUserIdsAndRoles() as $userData) {
            $batchInsertIdsAndRoles[] = [
                'user_id' => $userData['user_id'],
                'project_id' => $project->id,
                'role' => $userData['role']->value,
            ];
        }
        ProjectUser::insert($batchInsertIdsAndRoles);
        //$project->users()->attach($dto->getUserIds()->toArray());

        return $project;
    }
}

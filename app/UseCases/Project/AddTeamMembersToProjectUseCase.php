<?php

namespace App\UseCases\Project;

use App\Models\ProjectUser;
use App\UseCases\Project\DTOs\AddTeamMembersToProjectInputDTO;


class AddTeamMembersToProjectUseCase
{
    public function execute(AddTeamMembersToProjectInputDTO $dto): void
    {
        $batchInsertIds = [];
        foreach ($dto->getUsersIds() as $userId) {
            $batchInsertIds[] = [
                'user_id' => $userId,
                'project_id' => $dto->getProjectId(),
            ];
        }
        ProjectUser::insert($batchInsertIds);
    }
}

<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use App\Models\Projects\ProjectUser;
use App\UseCases\Projects\DTOs\AddUsersToProjectInputDTO;

class AddUsersToProjectUseCase
{
    public function execute(Project $project, AddUsersToProjectInputDTO $dto): void
    {
        $rolesByUserIds = $dto->getRolesByUserIds();
        $incomingUserIds = array_keys($rolesByUserIds);
        $existingUserIds = ProjectUser::query()->where('project_id', $project->id)
            ->whereIn('user_id', $incomingUserIds)->pluck('user_id')->toArray();
        $batchInsert = [];
        $now = now();
        foreach ($rolesByUserIds as $userId => $role) {
            if (in_array($userId, $existingUserIds)) {
                continue;
            }
            $batchInsert[] = [
                'user_id' => $userId,
                'project_id' => $project->id,
                'role' => $role,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if (!empty($batchInsert)) {
            ProjectUser::insertOrIgnore($batchInsert);
        }
    }
}

<?php

namespace App\UseCases\Project;

use App\Models\Project;
use App\Models\ProjectUser;
use Illuminate\Support\Collection;

class GetMembersUseCase
{
    public function execute(int $project_id): Collection
    {
        return Project::findOrFail($project_id)->users()->get();
    }
}

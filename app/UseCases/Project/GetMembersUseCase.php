<?php

namespace App\UseCases\Project;

use App\Models\Project;
use Illuminate\Support\Collection;

class GetMembersUseCase
{
    public function execute(int $project_id): Collection
    {
        return Project::find($project_id)->users()->get();
    }
}

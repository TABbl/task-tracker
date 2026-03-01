<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use Illuminate\Support\Collection;

class GetBoardsWithTasksUseCase
{
    public function execute(Project $project): Collection
    {
        return $project->boards()->with(['columns.tasks'])->get();
    }
}

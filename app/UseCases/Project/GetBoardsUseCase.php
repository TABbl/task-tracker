<?php

namespace App\UseCases\Project;

use App\Models\Project;
use Illuminate\Support\Collection;

class GetBoardsUseCase
{
    public function execute(int $project_id): Collection
    {
        return Project::find($project_id)->boards()->get();
    }
}

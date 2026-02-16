<?php

namespace App\UseCases\Project;

use App\Models\Board;
use App\Models\Project;
use Illuminate\Support\Collection;

class GetBoardsUseCase
{
    public function execute(Project $project): Collection
    {
        return $project->boards()->get();
    }
}

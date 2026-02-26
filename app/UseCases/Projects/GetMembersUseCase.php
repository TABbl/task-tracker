<?php

namespace App\UseCases\Projects;

use App\Models\Projects\Project;
use Illuminate\Support\Collection;

class GetMembersUseCase
{
    public function execute(Project $project): Collection
    {
        return $project->users()->get();
    }
}

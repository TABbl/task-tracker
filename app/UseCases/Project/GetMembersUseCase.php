<?php

namespace App\UseCases\Project;

use App\Models\Project;
use App\Models\ProjectUser;
use Illuminate\Support\Collection;

class GetMembersUseCase
{
    public function execute(Project $project): Collection
    {
        return $project->users()->get();
    }
}

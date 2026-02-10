<?php

namespace App\UseCases\Project;

use App\Models\Board;
use App\Models\Project;
use Illuminate\Support\Collection;

class GetBoardsUseCase
{
    public function execute(int $project_id): Collection
    {
        return Board::where('project_id',$project_id)->get();
    }
}

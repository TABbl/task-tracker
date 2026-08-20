<?php

namespace App\UseCases\Projects;

use App\Models\User;
use Illuminate\Support\Collection;

class GetProjectUseCase
{
    public function execute(User $user): Collection
    {
        return $user->projects()->get();
    }
}

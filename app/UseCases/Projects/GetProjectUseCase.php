<?php

namespace App\UseCases\Projects;

use App\Models\User;
use Illuminate\Support\Collection;

class GetProjectUseCase
{
    public function execute(User $user): Collection
    {
        /** @var \Illuminate\Http\Request|\Illuminate\Foundation\Http\FormRequest $request */

        return $user->projects()->get(); // FIX
    }
}

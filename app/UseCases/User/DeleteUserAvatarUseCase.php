<?php

namespace App\UseCases\User;

use App\Models\User;

class DeleteUserAvatarUseCase
{
    public function execute(User $user): void
    {
        $user->clearMediaCollection('avatar');
    }
}

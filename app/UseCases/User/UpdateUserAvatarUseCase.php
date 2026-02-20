<?php

namespace App\UseCases\Registration;

use App\Models\User;
use App\UseCases\User\DTOs\UpdateUserAvatarInputDTO;

class UpdateUserAvatarUseCase
{
    public function execute(User $user, UpdateUserAvatarInputDTO $dto): void
    {
        $user->clearMediaCollection('avatar');
        $user->addMedia($dto->getAvatar())->toMediaCollection('avatar');
    }
}

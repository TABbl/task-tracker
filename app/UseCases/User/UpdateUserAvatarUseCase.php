<?php

namespace App\UseCases\User;

use App\Models\User;
use App\UseCases\User\DTOs\UpdateUserAvatarInputDTO;
use Illuminate\Support\Facades\DB;

class UpdateUserAvatarUseCase
{
    public function execute(User $user, UpdateUserAvatarInputDTO $dto): void
    {
        DB::transaction(function () use ($user, $dto) {
            $user->clearMediaCollection('avatar');
            $user->addMedia($dto->getAvatar())->toMediaCollection('avatar');
        });
    }
}

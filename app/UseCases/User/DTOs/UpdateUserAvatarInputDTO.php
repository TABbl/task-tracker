<?php

namespace App\UseCases\User\DTOs;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class UpdateUserAvatarInputDTO
{
    public function __construct(
        protected readonly UploadedFile $avatar
    ) {}

    public function getAvatar(): UploadedFile
    {
        return $this->avatar;
    }

    public static function fromRequest(Request $request): UpdateUserAvatarInputDTO
    {
        $data = $request->validated();
        $avatar = $data['avatar'];
        return new UpdateUserAvatarInputDTO($avatar);
    }
}

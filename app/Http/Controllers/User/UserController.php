<?php

namespace App\Http\Controllers\User;

use Illuminate\Routing\Controller;
use App\Http\Requests\User\UpdateUserAvatarRequest;
use App\UseCases\User\DTOs\UpdateUserAvatarInputDTO;
use App\UseCases\Registration\UpdateUserAvatarUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function updateUserAvatar(UpdateUserAvatarRequest $request, UpdateUserAvatarUseCase $useCase)
    {
        $user = $request->user();
        $updateUserAvatarDTO = UpdateUserAvatarInputDTO::fromRequest($request);
        DB::transaction(function () use ($user, $updateUserAvatarDTO, $useCase) {
            return $useCase->execute($user, $updateUserAvatarDTO);
        });
        return new JsonResponse([
            'success' => true
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Requests\User\UpdateUserAvatarRequest;
use App\UseCases\User\DeleteUserAvatarUseCase;
use App\UseCases\User\DTOs\UpdateUserAvatarInputDTO;
use App\UseCases\User\UpdateUserAvatarUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function updateUserAvatar(UpdateUserAvatarRequest $request, UpdateUserAvatarUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $updateUserAvatarDTO = UpdateUserAvatarInputDTO::fromRequest($request);
        $useCase->execute($user, $updateUserAvatarDTO);
        return new JsonResponse([
            'success' => true,
        ], 201);
    }

    public function deleteUserAvatar(Request $request, DeleteUserAvatarUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $useCase->execute($user);
        return new JsonResponse([
            'success' => true,
        ], 201);
    }
}

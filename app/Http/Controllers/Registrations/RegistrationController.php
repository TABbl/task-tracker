<?php

namespace App\Http\Controllers\Registrations;

use App\Http\Requests\Registrations\RegisterUserRequest;
use App\UseCases\Registrations\DTOs\RegisterUserInputDTO;
use App\UseCases\Registrations\RegisterUserUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class RegistrationController extends Controller
{
    public function register(RegisterUserRequest $request, RegisterUserUseCase $useCase): JsonResponse
    {
        $dto = RegisterUserInputDTO::fromRequest($request);
        $userAndToken = $useCase->execute($dto);
        return new JsonResponse([
            'success' => true,
            'data' => [
                'user' => $userAndToken->getUser()->toArray(),
                'auth_token' => $userAndToken->getToken(),
            ],
        ], 201);
    }
}

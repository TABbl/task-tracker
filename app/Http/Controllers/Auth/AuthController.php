<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\AuthenticateUserRequest;
use App\Http\Requests\Auth\SendAuthCodeToEmailRequest;
use App\UseCases\Auth\AuthenticateUserUseCase;
use App\UseCases\Auth\DTOs\AuthenticateUserInputDTO;
use App\UseCases\Auth\DTOs\SendAuthCodeToEmailInputDTO;
use App\UseCases\Auth\SendAuthCodeToEmailUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    public function sendAuthCodeToEmail(SendAuthCodeToEmailRequest $request, SendAuthCodeToEmailUseCase $useCase): void
    {
        $dto = SendAuthCodeToEmailInputDTO::fromRequest($request);
        $useCase->execute($dto);
    }

    public function authenticateUser(AuthenticateUserRequest $request, AuthenticateUserUseCase $useCase): JsonResponse
    {
        $dto = AuthenticateUserInputDTO::fromRequest($request);
        $token = $useCase->execute($dto);
        return new JsonResponse([
            'success' => true,
            'data' => $token,
        ], 201);
    }
}

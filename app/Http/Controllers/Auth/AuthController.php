<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\AuthenticateUserRequest;
use App\Http\Requests\Auth\SendEmailAuthCodeRequest;
use App\UseCases\Auth\AuthenticateUserUseCase;
use App\UseCases\Auth\DTOs\AuthenticateUserInputDTO;
use App\UseCases\Auth\DTOs\SendEmailAuthCodeInputDTO;
use App\UseCases\Auth\SendEmailAuthCodeUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class AuthController extends Controller
{
    public function sendEmailAuthCode(SendEmailAuthCodeRequest $request, SendEmailAuthCodeUseCase $useCase): void
    {
        $dto = SendEmailAuthCodeInputDTO::fromRequest($request);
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

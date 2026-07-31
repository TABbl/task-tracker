<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\AuthenticateUserRequest;
use App\Http\Requests\Auth\SendAuthCodeToEmailRequest;
use App\UseCases\Auth\AuthenticateUserUseCase;
use App\UseCases\Auth\DTOs\AuthenticateUserInputDTO;
use App\UseCases\Auth\DTOs\SendAuthCodeToEmailInputDTO;
use App\UseCases\Auth\DTOs\ValidateTokenInputDTO;
use App\UseCases\Auth\SendAuthCodeToEmailUseCase;
use App\UseCases\Auth\ValidateTokenUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function validateToken(Request $request, ValidateTokenUseCase $useCase): JsonResponse
    {
        $dto = ValidateTokenInputDTO::fromRequest($request);
        try {
            $result = $useCase->execute($dto);
            return new JsonResponse([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => $e->getMessage(),
            ], 401);
        }
    }
}

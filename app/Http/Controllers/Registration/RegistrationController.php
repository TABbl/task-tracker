<?php

namespace App\Http\Controllers\Registration;

use App\UseCases\Registration\DTOs\RegisterTeammatesInputDTO;
use Illuminate\Routing\Controller;
use App\Http\Requests\Registration\RegisterTeammatesRequest;
use App\UseCases\Registration\RegisterTeammatesUseCase;
use Illuminate\Http\JsonResponse;

class RegistrationController extends Controller
{
    public function registerTeammates(RegisterTeammatesRequest $request, RegisterTeammatesUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $dto = RegisterTeammatesInputDTO::fromRequest($request);
        $useCase->execute($dto, $user->team()->first());
        return new JsonResponse([
            'success' => true,
            'data' => '',
        ], 201);
    }
}

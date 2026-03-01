<?php

namespace App\Http\Controllers\Registrations;

use App\Http\Requests\Registrations\RegisterTeammatesRequest;
use App\Http\Requests\Teams\RegisterTeamAndAdminRequest;
use App\UseCases\Registrations\DTOs\RegisterTeamAndAdminInputDTO;
use App\UseCases\Registrations\DTOs\RegisterTeammatesInputDTO;
use App\UseCases\Registrations\RegisterTeamAndAdminUseCase;
use App\UseCases\Registrations\RegisterTeammatesUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function registerTeamAndAdmin(
        RegisterTeamAndAdminRequest $request,
        RegisterTeamAndAdminUseCase $useCase
    ): JsonResponse
    {
        $registerTeamAndAdminDTO = RegisterTeamAndAdminInputDTO::fromRequest($request);
        $teamAndAdminDTO = DB::transaction(function () use ($registerTeamAndAdminDTO, $useCase) {
            return $useCase->execute($registerTeamAndAdminDTO);
        });
        // TODO: extract out of here soon
        $authToken = $teamAndAdminDTO->getUser()->createToken('token')->plainTextToken;
        $response = array_merge($teamAndAdminDTO->toArray(), ['auth_token' => $authToken]);
        return new JsonResponse([
            'success' => true,
            'data' => $response,
        ], 201);
    }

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

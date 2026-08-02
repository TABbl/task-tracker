<?php

namespace App\Http\Controllers\Teams;

use App\Http\Requests\Teams\CreateTeamRequest;
use App\UseCases\Teams\CreateTeamUseCase;
use App\UseCases\Teams\DTOs\CreateTeamInputDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class TeamController extends Controller
{
    public function createTeam(CreateTeamRequest $request, CreateTeamUseCase $useCase): JsonResponse
    {
        $dto = CreateTeamInputDTO::fromRequest($request);
        $team = $useCase->execute($request->user(), $dto);
        return new JsonResponse([
            'success' => true,
            'data' => $team->toArray(),
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Registration;

use App\Http\Requests\Registration\RegisterTeammatesRequest;
use App\Http\Requests\Teams\RegisterTeamAndAdminRequest;
use App\UseCases\Registration\DTOs\RegisterTeamAndAdminInputDTO;
use App\UseCases\Registration\DTOs\RegisterTeammatesInputDTO;
use App\UseCases\Registration\RegisterTeamAndAdminUseCase;
use App\UseCases\Registration\RegisterTeammatesUseCase;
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
        /** @var \Illuminate\Http\Request|\Illuminate\Foundation\Http\FormRequest $request */
        $user = $request->user();
        $dto = RegisterTeammatesInputDTO::fromRequest($request);
        $useCase->execute($dto, $user->team()->first());
        return new JsonResponse([
            'success' => true,
            'data' => '',
        ], 201);
    }
}

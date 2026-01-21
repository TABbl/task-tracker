<?php

namespace App\Http\Controllers\Auth;

use App\UseCases\Auth\RegisterTeam\DTOs\RegisterTeamInputDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;
use App\Http\Requests\Teams\RegisterTeamRequest;
use App\UseCases\Auth\RegisterTeam\RegisterTeamUseCase;
use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;
use App\UseCases\Auth\RegisterUser\RegisterUserUseCase;
use App\Enums\Users\UserRoleEnum;

class AuthController extends Controller
{

    public function registerTeam(
        RegisterTeamRequest $request,
        RegisterTeamUseCase $registerTeamUseCase,
        RegisterUserUseCase $registerUserUseCase
    ): JsonResponse {
        $data = $request->validated();
        $registerTeamDto = new RegisterTeamInputDTO($data['team_name']);
        $registerUserDTO = new RegisterUserInputDto(
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['password'],
        );
        $response = DB::transaction(function () use ($registerTeamDto, $registerUserDTO, $registerTeamUseCase, $registerUserUseCase) {
            $team = $registerTeamUseCase->execute($registerTeamDto);
            $userTeamAdmin = $registerUserUseCase->execute($registerUserDTO, $team, UserRoleEnum::ADMIN);
            return array_merge($userTeamAdmin->toArray(), $team->toArray());
        });
        return new JsonResponse([
            'success' => true,
            'data' => $response,
        ], 201);
    }
}

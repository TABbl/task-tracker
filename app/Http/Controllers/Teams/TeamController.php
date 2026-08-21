<?php

namespace App\Http\Controllers\Teams;

use App\Http\Requests\Registrations\InviteTeammatesRequest;
use App\Http\Requests\Teams\AcceptTeamInvitationRequest;
use App\Http\Requests\Teams\CreateTeamRequest;
use App\Http\Requests\Teams\UpdateTeamUserRoleRequest;
use App\Models\Teams\Team;
use App\Models\User;
use App\UseCases\Registrations\DTOs\InviteTeammatesInputDTO;
use App\UseCases\Teams\AcceptTeamInvitationUseCase;
use App\UseCases\Teams\ArchivingTeamUserUseCase;
use App\UseCases\Teams\CreateTeamUseCase;
use App\UseCases\Teams\DTOs\AcceptTeamInvitationInputDTO;
use App\UseCases\Teams\DTOs\CreateTeamInputDTO;
use App\UseCases\Teams\DTOs\UpdateTeamUserRoleInputDTO;
use App\UseCases\Teams\GetTeamUsersUseCase;
use App\UseCases\Teams\InviteTeammatesUseCase;
use App\UseCases\Teams\UpdateTeamUserRoleUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function inviteTeammates(Team $team, InviteTeammatesRequest $request, InviteTeammatesUseCase $useCase): JsonResponse
    {
        $dto = InviteTeammatesInputDTO::fromRequest($request);
        $useCase->execute($dto, $team);
        return new JsonResponse([
            'success' => true,
            'data' => '',
        ], 201);
    }

    public function acceptTeamInvitation(AcceptTeamInvitationRequest $request, AcceptTeamInvitationUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $dto = AcceptTeamInvitationInputDTO::fromRequest($request);
        $useCase->execute($user, $dto);
        return new JsonResponse([
            'success' => true,
        ], 200);
    }

    public function archivingTeamUser(Team $team, User $user, ArchivingTeamUserUseCase $useCase): JsonResponse
    {
        $useCase->execute($team, $user);
        return new JsonResponse([
            'success' => true,
        ], 204);
    }

    public function getTeamUsers(Request $request, Team $team, GetTeamUsersUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $teamUsers = $useCase->execute($user, $team);
        return new JsonResponse([
            'success' => true,
            'data' => $teamUsers->toArray(),
        ], 200);
    }

    public function updateTeamUserRole(
        Team $team,
        User $user,
        UpdateTeamUserRoleRequest $request,
        UpdateTeamUserRoleUseCase $useCase
    ): JsonResponse {
        /** @var User $authUser */
        $authUser = $request->user();
        $dto = UpdateTeamUserRoleInputDTO::fromRequest($request);
        $useCase->execute($team, $user, $authUser, $dto);
        return new JsonResponse([
            'success' => true,
        ], 200);
    }
}

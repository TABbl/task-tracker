<?php

namespace App\Http\Controllers\Teams;

use App\Enums\Teams\TeamUserRoleEnum;
use App\Http\Requests\Registrations\InviteTeammatesRequest;
use App\Http\Requests\Teams\AcceptTeamInvitationRequest;
use App\Http\Requests\Teams\CreateTeamRequest;
use App\Models\Teams\Team;
use App\Models\Teams\TeamUser;
use App\UseCases\Registrations\DTOs\InviteTeammatesInputDTO;
use App\UseCases\Teams\AcceptTeamInvitationUseCase;
use App\UseCases\Teams\CreateTeamUseCase;
use App\UseCases\Teams\DTOs\AcceptTeamInvitationInputDTO;
use App\UseCases\Teams\DTOs\CreateTeamInputDTO;
use App\UseCases\Teams\InviteTeammatesUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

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
        $user = $request->user();
        if (!TeamUser::where('team_id', $team->id)
            ->where('user_id', $user->id)->whereIn('role', [TeamUserRoleEnum::ADMIN, TeamUserRoleEnum::MANAGER])->exists()
        ) {
            throw new AccessDeniedHttpException;
        }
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
}

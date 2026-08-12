<?php

namespace App\Http\Controllers\Projects;

use App\Http\Requests\Projects\AddMembersToProjectRequest;
use App\Http\Requests\Projects\AddProjectRequest;
use App\Models\Projects\Project;
use App\Models\User;
use App\UseCases\Projects\AddMembersToProjectUseCase;
use App\UseCases\Projects\AddProjectUseCase;
use App\UseCases\Projects\DTOs\AddMembersToProjectInputDTO;
use App\UseCases\Projects\DTOs\AddProjectInputDTO;
use App\UseCases\Projects\GetBoardsWithTasksUseCase;
use App\UseCases\Projects\GetMembersUseCase;
use App\UseCases\Projects\GetProjectUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ProjectController extends Controller
{
    // TODO: разделить создание проекта и добавления в него пользователей
    public function addProject(AddProjectRequest $request, AddProjectUseCase $useCase): Project
    {
        $addProjectDTO = AddProjectInputDTO::fromRequest($request);

        return $useCase->execute($addProjectDTO);
    }

    public function getProjects(Request $request, GetProjectUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $projects = $useCase->execute($user);
        $response = $projects->toArray();

        return new JsonResponse([
            'success' => true,
            'data' => $response,
        ], 200);
    }

    public function addMembersToProject(Project $project, AddMembersToProjectRequest $request, AddMembersToProjectUseCase $useCase): JsonResponse
    {
        $addMembersToProjectDTO = AddMembersToProjectInputDTO::fromRequest($request);
        $useCase->execute($project, $addMembersToProjectDTO);

        return new JsonResponse([
            'success' => true,
        ], 201);
    }

    public function getMembers(Project $project, GetMembersUseCase $useCase, Request $request): JsonResponse
    {
        if ($project->team_id !== $request->user()->team_id) {
            throw new AccessDeniedHttpException;
        }
        $members = $useCase->execute($project);
        $response = $members->toArray();

        return new JsonResponse([
            'success' => true,
            'data' => $response,
        ], 200);
    }

    public function getBoardsWithTasks(
        Request $request,
        Project $project,
        GetBoardsWithTasksUseCase $useCase
    ): JsonResponse {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $project->team_id) {
            throw new AccessDeniedHttpException;
        }
        $boardsWithTasks = $useCase->execute($project);
        $response = $boardsWithTasks->toArray();

        return new JsonResponse([
            'success' => true,
            'data' => $response,
        ], 200);
    }
}

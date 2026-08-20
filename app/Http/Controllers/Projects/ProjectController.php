<?php

namespace App\Http\Controllers\Projects;

use App\Http\Requests\Projects\AddUsersToProjectRequest;
use App\Http\Requests\Projects\AddProjectRequest;
use App\Http\Requests\Projects\UpdateProjectUserRoleRequest;
use App\Http\Requests\Projects\UpdateProjectUsersRolesRequest;
use App\Models\Projects\Project;
use App\Models\Teams\Team;
use App\Models\User;
use App\UseCases\Projects\AddUsersToProjectUseCase;
use App\UseCases\Projects\AddProjectUseCase;
use App\UseCases\Projects\DTOs\AddUsersToProjectInputDTO;
use App\UseCases\Projects\DTOs\AddProjectInputDTO;
use App\UseCases\Projects\DTOs\UpdateProjectUserRoleInputDTO;
use App\UseCases\Projects\DTOs\UpdateProjectUsersRolesInputDTO;
use App\UseCases\Projects\GetBoardsWithTasksUseCase;
use App\UseCases\Projects\GetUsersByProjectUseCase;
use App\UseCases\Projects\GetProjectUseCase;
use App\UseCases\Projects\UpdateProjectUserRoleUseCase;
use App\UseCases\Projects\UpdateProjectUsersRolesUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProjectController extends Controller
{
    public function addProject(Team $team, AddProjectRequest $request, AddProjectUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $addProjectDTO = AddProjectInputDTO::fromRequest($request);
        $project = $useCase->execute($user, $team, $addProjectDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $project->toArray(),
        ], 200);
    }

    public function getProjects(Request $request, GetProjectUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $projects = $useCase->execute($user);
        return new JsonResponse([
            'success' => true,
            'data' => $projects->toArray(),
        ], 200);
    }

    public function addUsersToProject(
        Project $project,
        AddUsersToProjectRequest $request,
        AddUsersToProjectUseCase $useCase
    ): JsonResponse
    {
        $addUsersToProjectDTO = AddUsersToProjectInputDTO::fromRequest($request);
        $useCase->execute($project, $addUsersToProjectDTO);
        return new JsonResponse([
            'success' => true,
        ], 201);
    }

    public function getUsersByProject(Project $project, GetUsersByProjectUseCase $useCase): JsonResponse
    {
        $users = $useCase->execute($project);
        return new JsonResponse([
            'success' => true,
            'data' => $users->toArray(),
        ], 200);
    }

    public function getBoardsWithTasks(Project $project, GetBoardsWithTasksUseCase $useCase): JsonResponse
    {
        $boardsWithTasks = $useCase->execute($project);
        return new JsonResponse([
            'success' => true,
            'data' => $boardsWithTasks->toArray(),
        ], 200);
    }

    public function updateProjectUsersRoles(
        Project $project,
        UpdateProjectUsersRolesRequest $request,
        UpdateProjectUsersRolesUseCase $useCase
    ): JsonResponse
    {
        $updateProjectUsersRolesDTO = UpdateProjectUsersRolesInputDTO::fromRequest($request);
        $useCase->execute($project, $updateProjectUsersRolesDTO);
        return new JsonResponse([
            'success' => true,
        ], 200);
    }

    public function updateProjectUserRole(
        Project $project,
        User $user,
        UpdateProjectUserRoleRequest $request,
        UpdateProjectUserRoleUseCase $useCase
    ): JsonResponse
    {
        $updateProjectUserRoleDTO = UpdateProjectUserRoleInputDTO::fromRequest($request);
        $useCase->execute($project, $user, $updateProjectUserRoleDTO);
        return new JsonResponse([
            'success' => true,
        ], 200);
    }
}

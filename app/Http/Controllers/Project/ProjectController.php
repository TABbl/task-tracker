<?php

namespace App\Http\Controllers\Project;

use Illuminate\Routing\Controller;
use App\Http\Requests\Projects\AddProjectRequest;
use App\Http\Requests\Projects\AddMembersToProjectRequest;
use App\UseCases\Project\DTOs\AddProjectInputDTO;
use App\Models\Project;
use App\UseCases\Project\AddProjectUseCase;
use App\UseCases\Project\GetProjectUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\UseCases\Project\DTOs\AddMembersToProjectInputDTO;
use App\UseCases\Project\AddMembersToProjectUseCase;
use App\UseCases\Project\GetMembersUseCase;
use App\UseCases\Project\GetBoardsUseCase;


class ProjectController extends Controller
{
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
            'data' => $response
        ], 200);
    }
    public function addMembersToProject(Project $project, AddMembersToProjectRequest $request, AddMembersToProjectUseCase $useCase): JsonResponse
    {
        $addMembersToProjectDTO = AddMembersToProjectInputDTO::fromRequest($request);
        $useCase->execute($project, $addMembersToProjectDTO);
        return new JsonResponse([
            'success' => true
        ], 201);
    }
    public function getMembers(Project $project, GetMembersUseCase $useCase): JsonResponse
    {
        if ($project->team_id !== auth()->user()->team_id) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Unauthorized access to this project'
            ], 403);
        }

        $members = $useCase->execute($project);
        $response = $members->toArray();

        return new JsonResponse([
            'success' => true,
            'data' => $response
        ], 200);
    }
    public function getBoards(Project $project, GetBoardsUseCase $useCase): JsonResponse
    {
        $boards = $useCase->execute($project);
        $response = $boards->toArray();
        return new JsonResponse([
            'success' => true,
            'data' => $response
        ], 200);
    }
}

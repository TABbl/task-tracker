<?php

namespace App\Http\Controllers\Project;

use Illuminate\Routing\Controller;
use App\Http\Requests\Projects\AddProjectRequest;
use App\Http\Requests\Projects\AddTeamMembersToProjectRequest;
use App\UseCases\Project\DTOs\AddProjectInputDTO;
use App\Models\Project;
use App\UseCases\Project\AddProjectUseCase;
use App\UseCases\Project\GetProjectUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\UseCases\Project\DTOs\AddTeamMembersToProjectInputDTO;
use App\UseCases\Project\AddTeamMembersToProjectUseCase;
use App\UseCases\Project\GetMembersUseCase;
use App\UseCases\Project\GetBoardsUseCase;


class ProjectController extends Controller
{
    public function addProject(AddProjectRequest $request, AddProjectUseCase $useCase): Project
    {
        //TODO Добавлять проект и участников в проект может только админ и менеджер
        $addProjectDTO = AddProjectInputDTO::fromRequest($request);
        return $useCase->execute($addProjectDTO);
    }
    public function getProjects(Request $request, getProjectUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $projects = $useCase->execute($user);
        $response = $projects->toArray();
        return new JsonResponse([
            'succes' => true,
            'data' => $response
        ], 200);
    }
    public function addTeamMembersToProject(AddTeamMembersToProjectRequest $request, AddTeamMembersToProjectUseCase $useCase)
    {
        $AddTeamMembersToProjectDTO = AddTeamMembersToProjectInputDTO::fromRequest($request);
        $useCase->execute($AddTeamMembersToProjectDTO);
        return new JsonResponse([
            'succes' => true
        ], 201);
    }
    public function getMembers(int $project_id, GetMembersUseCase $useCase): JsonResponse
    {
        $members = $useCase->execute($project_id);
        $response = $members->toArray();
        return new JsonResponse([
            'succes' => true,
            'data' => $response
        ], 200);
    }
    public function getBoards(int $project_id, GetBoardsUseCase $useCase): JsonResponse
    {
        $boards = $useCase->execute($project_id);
        $response = $boards->toArray();
        return new JsonResponse([
            'succes' => true,
            'data' => $response
        ], 200);
    }
}

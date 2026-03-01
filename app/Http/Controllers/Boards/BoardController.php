<?php

namespace App\Http\Controllers\Boards;

use App\Http\Requests\Boards\AddColumnToBoardRequest;
use App\Http\Requests\Boards\UpdateBoardColumnRequest;
use App\Http\Requests\Boards\UpdateBoardTitleRequest;
use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\Models\User;
use App\UseCases\Boards\AddColumnToBoardUseCase;
use App\UseCases\Boards\DeleteBoardColumnUseCase;
use App\UseCases\Boards\DeleteBoardUseCase;
use App\UseCases\Boards\DTOs\AddColumnToBoardInputDTO;
use App\UseCases\Boards\DTOs\UpdateBoardColumnInputDTO;
use App\UseCases\Boards\DTOs\UpdateBoardTitleInputDTO;
use App\UseCases\Boards\UpdateBoardColumnUseCase;
use App\UseCases\Boards\UpdateBoardTitleUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class BoardController extends Controller
{
    public function updateBoardTitle(Board $board, UpdateBoardTitleRequest $request, UpdateBoardTitleUseCase $useCase)
    : JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $updateBoardTitleDTO = UpdateBoardTitleInputDTO::fromRequest($request);
        $board = $useCase->execute($board, $updateBoardTitleDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $board->toArray(),
        ], 200);
    }

    public function deleteBoard(Board $board, Request $request, DeleteBoardUseCase $useCase): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $useCase->execute($board);
        return new JsonResponse([
            'success' => true,
            'data' => 'deleted',
        ]);
    }

    public function addColumnToBoard(Board $board, AddColumnToBoardRequest $request, AddColumnToBoardUseCase $useCase)
    : JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $addColumnToBoardDTO = AddColumnToBoardInputDTO::fromRequest($request);
        $boardColumn = $useCase->execute($board, $addColumnToBoardDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $boardColumn->toArray(),
        ]);
    }

    public function deleteBoardColumn(
        Board $board,
        BoardColumn $boardColumn,
        Request $request,
        DeleteBoardColumnUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $useCase->execute($boardColumn);
        return new JsonResponse([
            'success' => true,
            'data' => 'deleted',
        ]);
    }

    public function updateBoardColumn(
        Board $board,
        BoardColumn $boardColumn,
        UpdateBoardColumnRequest $request,
        UpdateBoardColumnUseCase $useCase
    ): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->team_id !== $board->project()->first()->team_id || (!$user->isAdmin() && !$user->isManager())) {
            throw new AccessDeniedHttpException();
        }
        $updateBoardColumnDTO = UpdateBoardColumnInputDTO::fromRequest($request);
        $boardColumn = $useCase->execute($boardColumn, $updateBoardColumnDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $boardColumn->toArray(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Boards;

use App\Http\Requests\Boards\AddColumnToBoardRequest;
use App\Http\Requests\Boards\UpdateBoardColumnRequest;
use App\Http\Requests\Boards\UpdateBoardTitleRequest;
use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\UseCases\Boards\AddColumnToBoardUseCase;
use App\UseCases\Boards\DeleteBoardColumnUseCase;
use App\UseCases\Boards\DeleteBoardUseCase;
use App\UseCases\Boards\DTOs\AddColumnToBoardInputDTO;
use App\UseCases\Boards\DTOs\UpdateBoardColumnInputDTO;
use App\UseCases\Boards\DTOs\UpdateBoardTitleInputDTO;
use App\UseCases\Boards\UpdateBoardColumnUseCase;
use App\UseCases\Boards\UpdateBoardTitleUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class BoardController extends Controller
{
    public function updateBoardTitle(Board $board, UpdateBoardTitleRequest $request, UpdateBoardTitleUseCase $useCase)
    : JsonResponse
    {
        $updateBoardTitleDTO = UpdateBoardTitleInputDTO::fromRequest($request);
        $board = $useCase->execute($board, $updateBoardTitleDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $board->toArray(),
        ], 200);
    }

    public function deleteBoard(Board $board, DeleteBoardUseCase $useCase): JsonResponse
    {
        $useCase->execute($board);
        return new JsonResponse([
            'success' => true,
            'data' => 'deleted',
        ]);
    }

    public function addColumnToBoard(Board $board, AddColumnToBoardRequest $request, AddColumnToBoardUseCase $useCase)
    : JsonResponse
    {
        $addColumnToBoardDTO = AddColumnToBoardInputDTO::fromRequest($request);
        $boardColumn = $useCase->execute($board, $addColumnToBoardDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $boardColumn->toArray(),
        ]);
    }

    public function deleteBoardColumn(
        BoardColumn $boardColumn,
        DeleteBoardColumnUseCase $useCase
    ): JsonResponse
    {
        $useCase->execute($boardColumn);
        return new JsonResponse([
            'success' => true,
            'data' => 'deleted',
        ]);
    }

    public function updateBoardColumn(
        BoardColumn $boardColumn,
        UpdateBoardColumnRequest $request,
        UpdateBoardColumnUseCase $useCase
    ): JsonResponse
    {
        $updateBoardColumnDTO = UpdateBoardColumnInputDTO::fromRequest($request);
        $boardColumn = $useCase->execute($boardColumn, $updateBoardColumnDTO);
        return new JsonResponse([
            'success' => true,
            'data' => $boardColumn->toArray(),
        ]);
    }
}

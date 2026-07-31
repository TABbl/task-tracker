<?php

namespace App\UseCases\Tasks;

use App\Enums\Tasks\TaskUserRoleEnum;
use App\Models\Boards\Board;
use App\Models\Boards\BoardColumn;
use App\Models\Tasks\Task;
use App\Models\Tasks\TaskUser;
use App\Models\User;
use App\UseCases\Tasks\DTOs\AddTaskToBoardInputDTO;
use DB;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AddTaskToBoardUseCase
{
    public function execute(User $user, Board $board, AddTaskToBoardInputDTO $dto): Task
    {
        if (!$this->isHasColumnById($board->id, $dto->getBoardColumnId())) {
            throw new NotFoundHttpException('board column not found');
        }
        $executorUser = null;
        if ($dto->getExecutorUserId()
            && (is_null($executorUser = User::find($dto->getExecutorUserId())) || $executorUser->team_id !== $user->team_id)
        ) {
            throw new NotFoundHttpException('executor user not found');
        }
        if (!$this->isUsersBelongToTeam($user->team_id, $dto->getMembersUsersIds())) {
            throw new AccessDeniedHttpException('member(s) not belong to team');
        }
        return DB::transaction(function () use ($user, $executorUser, $dto) {
            $now = now();
            $taskData = $dto->toArray();
            if (is_null($taskData['order'])) {
                $taskData['order'] = Task::where('board_column_id', $dto->getBoardColumnId())->max('order') + 1.0;
            }
            $task = Task::create($taskData);
            $batchTaskUsersArr = [
                'user_id' => $user->id,
                'task_id' => $task->id,
                'role' => TaskUserRoleEnum::CREATOR->value,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if ($executorUser) {
                $batchTaskUsersArr = array_merge($batchTaskUsersArr, [
                    'user_id' => $executorUser->id,
                    'task_id' => $task->id,
                    'role' => TaskUserRoleEnum::EXECUTOR->value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
            foreach ($dto->getMembersUsersIds() as $memberUserId) {
                $batchTaskUsersArr[] = [
                    'user_id' => $memberUserId,
                    'task_id' => $task->id,
                    'role' => TaskUserRoleEnum::MEMBER->value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            TaskUser::insert($batchTaskUsersArr);
            return $task;
        });
    }

    // TODO: extract to repository soon
    private function isUsersBelongToTeam(int $teamId, array $usersIds): bool
    {
        return !User::whereIn('id', $usersIds)->where('team_id', '!=', $teamId)->exists();
    }

    private function isHasColumnById(int $boardId, int $boardColumnId): bool
    {
        return BoardColumn::where('id', $boardColumnId)->where('board_id', $boardId)->exists();
    }
}

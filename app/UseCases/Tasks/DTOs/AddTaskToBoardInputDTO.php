<?php

namespace App\UseCases\Tasks\DTOs;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class AddTaskToBoardInputDTO
{
    public function __construct(
        protected int $boardColumnId,
        protected ?int $executorUserId,
        protected ?array $membersUsersIds,
        protected ?int $priorityId,
        protected string $title,
        protected ?string $description,
        protected ?int $order,
        protected ?CarbonImmutable $deadlineAt,
    )
    {
    }

    public function getBoardColumnId(): int
    {
        return $this->boardColumnId;
    }

    public function getExecutorUserId(): ?int
    {
        return $this->executorUserId;
    }

    public function getMembersUsersIds(): ?array
    {
        return $this->membersUsersIds;
    }

    public function getPriorityId(): ?int
    {
        return $this->priorityId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function getDeadlineAt(): ?CarbonImmutable
    {
        return $this->deadlineAt;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self(
            $data['boardColumnId'],
            $data['executor_user_id'] ?? null,
            isset($data['members_users_ids']) ? array_column($data['members_users_ids'], 'id') : null,
            $data['task_priority_id'] ?? null,
            $data['title'],
            $data['description'] ?? null,
            $data['order'] ?? null,
            isset($data['deadline_at'])
                ? CarbonImmutable::createFromFormat('Y-m-d H:i', $data['deadline_at'])
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'board_column_id' => $this->boardColumnId,
            'task_priority_id' => $this->priorityId,
            'title' => $this->title,
            'description' => $this->description,
            'order' => $this->order,
            'deadline_at' => $this->deadlineAt,
        ];
    }
}

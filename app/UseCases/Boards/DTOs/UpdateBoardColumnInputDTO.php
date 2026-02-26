<?php

namespace App\UseCases\Boards\DTOs;

use Illuminate\Http\Request;

class UpdateBoardColumnInputDTO
{
    public function __construct(protected string $title, public ?int $order)
    {
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public static function fromRequest(Request $request): self
    {
        $data = $request->validated();
        return new self($data['title'], $data['order'] ?? null);
    }
}

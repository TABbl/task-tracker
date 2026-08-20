<?php

namespace App\UseCases\Projects\DTOs;

use Illuminate\Http\Request;

class AddProjectInputDTO
{
    public function __construct(protected readonly string $name) {}

    public function getName(): string
    {
        return $this->name;
    }

    public static function fromRequest(Request $request): AddProjectInputDTO
    {
        $data = $request->validated();
        return new self($data['name']);
    }
}

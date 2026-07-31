<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_archived' => ['nullable', 'boolean'],
            'order' => ['nullable', 'numeric', 'min:0'],
            'deadline_at' => ['nullable', 'date', 'format:Y-m-d H:i'],
        ];
    }
}

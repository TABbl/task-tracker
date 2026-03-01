<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskPriorityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'task_priority_id' => ['nullable', 'integer', 'exists:task_priorities,id'],
        ];
    }
}

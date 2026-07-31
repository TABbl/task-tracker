<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class AddTaskToBoardRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'board_column_id' => ['required', 'integer', 'exists:board_columns,id'],
            'task_priority_id' => ['nullable', 'integer', 'exists:task_priorities,id'],
            'executor_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'members_users_ids.*' => ['nullable', 'array'],
            'members_users_ids.*.id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'numeric', 'min:0'],
            'deadline_at' => ['nullable', 'date', 'format:Y-m-d H:i'],
        ];
    }
}

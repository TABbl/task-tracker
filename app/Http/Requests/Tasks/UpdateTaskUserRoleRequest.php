<?php

namespace App\Http\Requests\Tasks;

use App\Enums\Tasks\TaskUserRoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskUserRoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'role' => ['required', 'string', Rule::in(TaskUserRoleEnum::getNames())],
        ];
    }
}

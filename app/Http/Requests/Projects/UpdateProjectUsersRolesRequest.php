<?php

namespace App\Http\Requests\Projects;

use App\Enums\Projects\ProjectUserRoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectUsersRolesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'users' => ['required', 'array', 'min:1'],
            'users.*.id' => ['required', 'integer', 'distinct', 'exists:users,id'],
            'users.*.role' => ['required', 'string', Rule::in(ProjectUserRoleEnum::getNames())],
        ];
    }
}

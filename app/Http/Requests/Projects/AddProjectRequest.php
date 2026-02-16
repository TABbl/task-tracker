<?php

namespace App\Http\Requests\Projects;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Users\UserRoleEnum;

class AddProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:64'],
            'users' => ['required', 'array', 'min:1'],
            'users.*.id' => ['required', 'integer', 'distinct', 'exists:users,id'],
            'users.*.role' => ['required', 'string', Rule::in(UserRoleEnum::getNames())],
        ];
    }
}

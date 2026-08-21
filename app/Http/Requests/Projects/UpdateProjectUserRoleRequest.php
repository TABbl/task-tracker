<?php

namespace App\Http\Requests\Projects;

use App\Enums\Projects\ProjectUserRoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectUserRoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', 'string', Rule::in(ProjectUserRoleEnum::getNames())],
        ];
    }
}

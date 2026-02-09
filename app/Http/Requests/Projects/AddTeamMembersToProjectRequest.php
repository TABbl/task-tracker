<?php

namespace App\Http\Requests\Projects;

use Illuminate\Foundation\Http\FormRequest;

class AddTeamMembersToProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'users' => ['required', 'array', 'min:1'],
            'users.*.id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}

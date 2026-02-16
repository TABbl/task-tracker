<?php

namespace App\Http\Requests\Projects;

use Illuminate\Foundation\Http\FormRequest;

class AddMembersToProjectRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'users' => ['required', 'array', 'min:1'],
            'users.*.id' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ];
    }
}

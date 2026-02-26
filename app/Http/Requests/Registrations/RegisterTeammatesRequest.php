<?php

namespace App\Http\Requests\Registrations;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Users\UserRoleEnum;

class RegisterTeammatesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'users' => ['required', 'array', 'min:1'],
            'users.*.first_name' => ['required', 'string', 'max:64'],
            'users.*.last_name' => ['required', 'string', 'max:64'],
            'users.*.email' => ['required', 'email:rfc', 'distinct', 'unique:users', 'max:255'],
            'users.*.role' => ['required', 'string', Rule::in(UserRoleEnum::getNames())],
        ];
    }
}

<?php

namespace App\Http\Requests\Registration;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\Users\UserRoleEnum;

class RegisterTeammatesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'users' => ['required', 'array'],
            'users.*.first_name' => ['required', 'string', 'max:64'],
            'users.*.last_name' => ['required', 'string', 'max:64'],
            'users.*.email' => ['required', 'email:rfc', 'unique:users', 'max:255'],
            'users.*.role' => ['required', 'integer', Rule::in(UserRoleEnum::getIntValues())],
        ];
    }
}

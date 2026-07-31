<?php

namespace App\Http\Requests\Teams;

use Illuminate\Foundation\Http\FormRequest;

class RegisterTeamAndAdminRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:64'],
            'last_name' => ['required', 'string', 'max:64'],
            'email' => ['required', 'email:rfc', 'unique:users', 'max:255'],
            'team_name' => ['required', 'string', 'max:32'],
        ];
    }
}

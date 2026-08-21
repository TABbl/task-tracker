<?php

namespace App\Http\Requests\Teams;

use App\Enums\Teams\TeamUserRoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamUserRoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', 'string', Rule::in(TeamUserRoleEnum::getNames())],
        ];
    }
}

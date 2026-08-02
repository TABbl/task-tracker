<?php

namespace App\Http\Requests\Teams;

use Illuminate\Foundation\Http\FormRequest;

class CreateTeamRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'team_name' => ['required', 'string', 'max:32'],
        ];
    }
}

<?php

namespace App\Http\Requests\Registrations;

use Illuminate\Foundation\Http\FormRequest;

class InviteTeammatesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'emails' => ['required', 'array', 'min:1', 'max:50'],
            'emails.*' => ['required', 'email:rfc', 'distinct', 'max:255'],
        ];
    }
}

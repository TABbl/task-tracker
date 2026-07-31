<?php

namespace App\Http\Requests\Boards;

use Illuminate\Foundation\Http\FormRequest;

class AddColumnToBoardRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:128'],
            'order' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}

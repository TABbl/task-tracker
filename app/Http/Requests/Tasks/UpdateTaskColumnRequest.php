<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskColumnRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'board_column_id' => ['required', 'integer', 'exists:board_columns,id'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date'    => 'sometimes|date',
            'type'    => 'sometimes|in:holiday,maintenance,other',
            'reason'  => 'nullable|string',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date'    => 'required|date',
            'type'    => 'required|in:holiday,maintenance,other',
            'reason'  => 'nullable|string',
        ];
    }
}


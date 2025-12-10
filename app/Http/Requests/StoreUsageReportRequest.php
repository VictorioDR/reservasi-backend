<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUsageReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reservation_id' => 'required|exists:reservations,id',
            'before_photo_path' => 'nullable',
            'after_photo_path' => 'nullable',

            'notes' => 'nullable|string',
            'status' => 'in:submitted,reviewed,action_required',
        ];
    }
}

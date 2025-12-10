<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUsageReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'after_photo_path' => 'nullable|string|starts_with:data:image',
            'notes' => 'nullable|string',
            'status' => 'in:submitted,reviewed,action_required',
        ];
    }
}

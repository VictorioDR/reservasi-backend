<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'image' => 'nullable|string|starts_with:data:image',
        ];
    }
}

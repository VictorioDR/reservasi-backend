<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'code' => 'nullable|string|max:50', // UNIQUE DIHAPUS
            'address' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'image' => 'nullable|string',
        ];
    }
}

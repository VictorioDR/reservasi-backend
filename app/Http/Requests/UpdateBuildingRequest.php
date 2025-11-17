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
        $id = $this->route('building') ?? $this->route('id');
        return [
            'name' => 'sometimes|required|string|max:255',
            'code' => "nullable|string|max:50|unique:buildings,code,{$id}",
            'address' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'image' => 'nullable|string',
        ];
    }
}

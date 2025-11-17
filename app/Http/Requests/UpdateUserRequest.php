<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function rules()
    {
        return [
            'username' => 'nullable|string|unique:users,username,' . $this->user->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string',
            'role_id' => 'nullable|exists:roles,id',
        ];
    }
}

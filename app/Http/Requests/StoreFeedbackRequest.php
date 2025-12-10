<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:suggestion,empty_class_report',
            'message' => 'required|string|max:1000',
            'related_reservation_id' => 'nullable|exists:reservations,id',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Tipe feedback wajib diisi.',
            'type.in' => 'Tipe feedback harus berupa suggestion atau empty_class_report.',
            'message.required' => 'Pesan feedback wajib diisi.',
            'message.string' => 'Pesan feedback harus berupa teks.',
            'message.max' => 'Pesan feedback maksimal 1000 karakter.',
            'related_reservation_id.exists' => 'ID reservasi tidak ditemukan.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}

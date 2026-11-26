<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_perangkat' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:150',
            'id_user' => 'required|exists:users,id_user',
            'api_key' => 'nullable|string|min:16|max:64',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_perangkat.required' => 'Nama perangkat wajib diisi.',
            'nama_perangkat.max' => 'Nama perangkat maksimal 100 karakter.',
            'lokasi.max' => 'Lokasi maksimal 150 karakter.',
            'id_user.required' => 'Pemilik wajib dipilih.',
            'id_user.exists' => 'Pemilik tidak valid.',
            'api_key.min' => 'API Key minimal 16 karakter.',
            'api_key.max' => 'API Key maksimal 64 karakter.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['umum', 'putra', 'putri'])],
            'village' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'contact_masked' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama kos',
            'category' => 'kategori',
            'village' => 'desa',
            'address' => 'alamat',
            'contact_masked' => 'kontak',
            'description' => 'deskripsi',
            'image_url' => 'URL foto',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute perlu diisi.',
            'url' => ':attribute harus berupa URL yang valid.',
            'max' => ':attribute terlalu panjang.',
        ];
    }
}

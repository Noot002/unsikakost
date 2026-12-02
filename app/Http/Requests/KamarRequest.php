<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kosId = $this->route('kos')?->id;
        $kamarId = $this->route('kamar')?->id;

        return [
            'number' => [
                'required', 'string', 'max:20',
                Rule::unique('kamar', 'number')
                    ->where(fn ($query) => $query->where('kos_id', $kosId))
                    ->ignore($kamarId),
            ],
            'type' => ['required', Rule::in(['single', 'double', 'exclusive'])],
            'price' => ['nullable', 'integer', 'min:0'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['kosong', 'terisi', 'tidak_tersedia'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'number' => 'nomor kamar',
            'type' => 'tipe kamar',
            'price' => 'harga',
            'facilities' => 'fasilitas',
            'status' => 'status kamar',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute perlu diisi.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute tidak boleh negatif.',
            'unique' => 'Nomor kamar sudah dipakai pada kos ini.',
            'in' => ':attribute tidak valid.',
        ];
    }
}

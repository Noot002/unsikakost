<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $penghuniId = $this->route('penghuni')?->id;

        return [
            'name' => ['required', 'string', 'max:120'],
            'nik' => [
                'required', 'digits:16',
                Rule::unique('penghuni', 'nik')->ignore($penghuniId),
            ],
            'phone' => ['required', 'digits_between:10,15'],
            'kamar_id' => ['required', 'exists:kamar,id'],
            'user_id' => [
                'nullable',
                Rule::unique('penghuni', 'user_id')->ignore($penghuniId),
                Rule::exists('users', 'id')->where('role', 'mahasiswa'),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama penghuni',
            'nik' => 'NIK',
            'phone' => 'nomor HP',
            'kamar_id' => 'kamar',
            'user_id' => 'akun mahasiswa',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute perlu diisi.',
            'digits' => ':attribute harus tepat 16 digit angka.',
            'digits_between' => ':attribute harus 10 sampai 15 digit angka.',
            'unique' => ':attribute sudah terdaftar.',
            'exists' => ':attribute tidak valid.',
        ];
    }
}

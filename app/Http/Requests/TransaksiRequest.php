<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'penghuni_id' => ['required', 'exists:penghuni,id'],
            'kamar_id' => ['required', 'exists:kamar,id'],
            'jenis' => ['required', Rule::in(['sewa', 'listrik', 'air', 'lain'])],
            'periode' => ['required', 'date'],
            'durasi_bulan' => ['nullable', 'integer', 'between:1,12', 'required_if:jenis,sewa'],
            'amount' => ['nullable', 'integer', 'min:0', 'required_unless:jenis,sewa'],
            'method' => ['required', Rule::in(['cash', 'transfer', 'qris'])],
            'due_date' => ['nullable', 'date', 'after_or_equal:periode'],
        ];
    }

    public function attributes(): array
    {
        return [
            'penghuni_id' => 'penghuni',
            'kamar_id' => 'kamar',
            'jenis' => 'jenis transaksi',
            'periode' => 'periode',
            'durasi_bulan' => 'durasi sewa',
            'amount' => 'nominal',
            'method' => 'metode bayar',
            'due_date' => 'jatuh tempo',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute perlu diisi.',
            'required_if' => ':attribute perlu diisi untuk transaksi sewa.',
            'required_unless' => ':attribute perlu diisi untuk biaya tambahan.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute tidak boleh negatif.',
            'between' => ':attribute harus antara 1 sampai 12 bulan.',
            'after_or_equal' => ':attribute tidak boleh sebelum periode.',
            'exists' => ':attribute tidak valid.',
        ];
    }
}

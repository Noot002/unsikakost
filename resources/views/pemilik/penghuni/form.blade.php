@extends('layouts.dashboard')

@section('content')
    @php
        $isEdit = $penghuni->exists;
        $action = $isEdit ? route('pemilik.penghuni.update', $penghuni) : route('pemilik.penghuni.store');
    @endphp

    <div class="max-w-2xl">
        <a href="{{ route('pemilik.penghuni.index') }}" class="text-sm text-teal-700 hover:underline">&larr; Penghuni</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Penghuni' : 'Tambah Penghuni' }}</h1>

        @if ($kamar->isEmpty())
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Belum ada kamar pada kos Anda. Tambahkan kamar lebih dulu sebelum mendaftarkan penghuni.
            </div>
        @endif

        <form method="POST" action="{{ $action }}" class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $penghuni->name) }}" required
                       class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nik" class="text-sm font-medium text-slate-700">NIK (16 digit)</label>
                    <input id="nik" name="nik" value="{{ old('nik', $penghuni->nik) }}" inputmode="numeric" maxlength="16" required
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('nik') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="text-sm font-medium text-slate-700">No HP (10–15 digit)</label>
                    <input id="phone" name="phone" value="{{ old('phone', $penghuni->phone) }}" inputmode="numeric" required
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="kamar_id" class="text-sm font-medium text-slate-700">Kamar</label>
                <select id="kamar_id" name="kamar_id" required class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Pilih kamar</option>
                    @foreach ($kamar as $item)
                        <option value="{{ $item->id }}" @selected((string) old('kamar_id', $penghuni->kamar_id) === (string) $item->id)>
                            {{ $item->kos?->name }} · {{ $item->number }} ({{ $item->statusLabel() }})
                        </option>
                    @endforeach
                </select>
                @error('kamar_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="user_id" class="text-sm font-medium text-slate-700">Akun mahasiswa (opsional)</label>
                <select id="user_id" name="user_id" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Tidak ditautkan</option>
                    @foreach ($mahasiswa as $item)
                        <option value="{{ $item->id }}" @selected((string) old('user_id', $penghuni->user_id) === (string) $item->id)>
                            {{ $item->email }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-400">Tautkan akun agar mahasiswa dapat melihat riwayat pembayarannya.</p>
                @error('user_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button>
                <a href="{{ route('pemilik.penghuni.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection

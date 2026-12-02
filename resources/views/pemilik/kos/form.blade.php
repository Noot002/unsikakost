@extends('layouts.dashboard')

@section('content')
    @php
        $isEdit = $kos->exists;
        $action = $isEdit ? route('pemilik.kos.update', $kos) : route('pemilik.kos.store');
    @endphp

    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Kos' : 'Tambah Kos' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Kontak disamarkan pada data awal. Isi kontak yang ingin ditampilkan.</p>

        <form method="POST" action="{{ $action }}" class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nama kos</label>
                <input id="name" name="name" value="{{ old('name', $kos->name) }}" required
                       class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="text-sm font-medium text-slate-700">Kategori</label>
                    <select id="category" name="category" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        @foreach (['umum' => 'Umum', 'putra' => 'Putra', 'putri' => 'Putri'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('category', $kos->category ?: 'umum') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="village" class="text-sm font-medium text-slate-700">Desa</label>
                    <input id="village" name="village" value="{{ old('village', $kos->village) }}" required
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('village') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="address" class="text-sm font-medium text-slate-700">Alamat</label>
                <input id="address" name="address" value="{{ old('address', $kos->address) }}" required
                       class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_masked" class="text-sm font-medium text-slate-700">Kontak</label>
                    <input id="contact_masked" name="contact_masked" value="{{ old('contact_masked', $kos->contact_masked ?: '08xx-xxxx-xxxx') }}"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('contact_masked') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="image_url" class="text-sm font-medium text-slate-700">URL foto (opsional)</label>
                    <input id="image_url" name="image_url" value="{{ old('image_url', $kos->image_url) }}" placeholder="https://..."
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('image_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="text-sm font-medium text-slate-700">Deskripsi (opsional)</label>
                <textarea id="description" name="description" rows="3"
                          class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('description', $kos->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button>
                <a href="{{ route('pemilik.kos.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection

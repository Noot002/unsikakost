@extends('layouts.dashboard')

@section('content')
    @php
        $isEdit = $kamar->exists;
        $action = $isEdit
            ? route('pemilik.kos.kamar.update', [$kos, $kamar])
            : route('pemilik.kos.kamar.store', $kos);
    @endphp

    <div class="max-w-2xl">
        <a href="{{ route('pemilik.kos.kamar.index', $kos) }}" class="text-sm text-teal-700 hover:underline">&larr; Kamar {{ $kos->name }}</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Kamar' : 'Tambah Kamar' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Nomor kamar unik per kos. Harga boleh dikosongkan, status menyesuaikan data.</p>

        <form method="POST" action="{{ $action }}" class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="number" class="text-sm font-medium text-slate-700">Nomor kamar</label>
                    <input id="number" name="number" value="{{ old('number', $kamar->number) }}" required placeholder="C-01"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="type" class="text-sm font-medium text-slate-700">Tipe</label>
                    <select id="type" name="type" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        @foreach (['single' => 'Single', 'double' => 'Double', 'exclusive' => 'Exclusive'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $kamar->type ?: 'single') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="text-sm font-medium text-slate-700">Harga per bulan (Rp)</label>
                    <input id="price" name="price" type="number" min="0" value="{{ old('price', $kamar->price) }}" placeholder="800000"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <p class="mt-1 text-xs text-slate-400">Kosongkan bila harga belum ditetapkan.</p>
                    @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                    <select id="status" name="status" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        @foreach (['kosong' => 'Kosong', 'terisi' => 'Terisi', 'tidak_tersedia' => 'Belum tersedia'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $kamar->status ?: 'tidak_tersedia') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="facilities" class="text-sm font-medium text-slate-700">Fasilitas</label>
                <textarea id="facilities" name="facilities" rows="2" placeholder="Kasur, lemari, WiFi"
                          class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('facilities', $kamar->facilities) }}</textarea>
                @error('facilities') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button>
                <a href="{{ route('pemilik.kos.kamar.index', $kos) }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection

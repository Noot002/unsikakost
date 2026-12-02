@extends('layouts.dashboard')

@section('content')
    @php
        $isEdit = $transaksi->exists;
        $action = $isEdit ? route('pemilik.transaksi.update', $transaksi) : route('pemilik.transaksi.store');
        $selectedJenis = old('jenis', $transaksi->jenis ?: 'sewa');
        $periode = old('periode', $transaksi->periode?->format('Y-m-d') ?: now()->format('Y-m-d'));
    @endphp

    <div class="max-w-3xl">
        <a href="{{ route('pemilik.transaksi.index') }}" class="text-sm text-teal-700 hover:underline">&larr; Transaksi</a>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Transaksi' : 'Catat Transaksi' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Untuk sewa, nominal dihitung dari harga kamar × durasi. Untuk biaya tambahan, isi nominal manual.</p>

        <form method="POST" action="{{ $action }}" x-data="{ jenis: '{{ $selectedJenis }}' }" class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="penghuni_id" class="text-sm font-medium text-slate-700">Penghuni</label>
                    <select id="penghuni_id" name="penghuni_id" required class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        <option value="">Pilih penghuni</option>
                        @foreach ($penghuni as $item)
                            <option value="{{ $item->id }}" @selected((string) old('penghuni_id', $transaksi->penghuni_id) === (string) $item->id)>
                                {{ $item->name }} · kamar {{ $item->kamar?->number ?? '—' }}
                            </option>
                        @endforeach
                    </select>
                    @error('penghuni_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kamar_id" class="text-sm font-medium text-slate-700">Kamar</label>
                    <select id="kamar_id" name="kamar_id" required class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        <option value="">Pilih kamar</option>
                        @foreach ($kamar as $item)
                            <option value="{{ $item->id }}" @selected((string) old('kamar_id', $transaksi->kamar_id) === (string) $item->id)>
                                {{ $item->kos?->name }} · {{ $item->number }} ({{ $item->priceLabel() }})
                            </option>
                        @endforeach
                    </select>
                    @error('kamar_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="jenis" class="text-sm font-medium text-slate-700">Jenis</label>
                    <select id="jenis" name="jenis" x-model="jenis" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        <option value="sewa">Sewa</option>
                        <option value="listrik">Listrik</option>
                        <option value="air">Air</option>
                        <option value="lain">Lain</option>
                    </select>
                    @error('jenis') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="periode" class="text-sm font-medium text-slate-700">Periode</label>
                    <input id="periode" name="periode" type="date" value="{{ $periode }}" required
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('periode') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div x-show="jenis === 'sewa'" x-cloak>
                    <label for="durasi_bulan" class="text-sm font-medium text-slate-700">Durasi (bulan)</label>
                    <input id="durasi_bulan" name="durasi_bulan" type="number" min="1" max="12"
                           value="{{ old('durasi_bulan', $transaksi->durasi_bulan ?: 1) }}"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('durasi_bulan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div x-show="jenis !== 'sewa'" x-cloak>
                    <label for="amount" class="text-sm font-medium text-slate-700">Nominal (Rp)</label>
                    <input id="amount" name="amount" type="number" min="0" value="{{ old('amount', $transaksi->amount) }}"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="method" class="text-sm font-medium text-slate-700">Metode bayar</label>
                    <select id="method" name="method" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                        @foreach (['transfer' => 'Transfer', 'cash' => 'Cash', 'qris' => 'QRIS'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('method', $transaksi->method ?: 'transfer') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="due_date" class="text-sm font-medium text-slate-700">Jatuh tempo (opsional)</label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date', $transaksi->due_date?->format('Y-m-d')) }}"
                           class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    @error('due_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="rounded-lg bg-slate-50 px-4 py-3 text-xs text-slate-500">
                Total sewa dihitung dari harga kamar yang dipilih. Bila harga kamar belum diisi, transaksi sewa akan ditolak sampai harga dilengkapi.
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button>
                <a href="{{ route('pemilik.transaksi.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection

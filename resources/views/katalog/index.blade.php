@extends('layouts.public')

@section('title', 'Katalog Kos — UnsikaKost')

@section('content')
    <section class="rounded-2xl bg-gradient-to-br from-teal-700 to-teal-900 px-6 py-10 text-white">
        <p class="text-sm font-medium text-teal-100">Direktori kos sekitar Unsika</p>
        <h1 class="mt-2 max-w-2xl text-3xl font-bold leading-tight sm:text-4xl">
            Temukan kos yang informasinya bisa diperiksa.
        </h1>
        <p class="mt-3 max-w-2xl text-sm text-teal-100">
            Harga, status kamar, dan kontak pemilik ditampilkan apa adanya. Data yang belum diisi pemilik ditandai “Belum tersedia”.
        </p>
        <div class="mt-6 flex flex-wrap gap-3 text-sm">
            <span class="rounded-full bg-white/10 px-3 py-1">{{ $kos->total() }} kos terverifikasi</span>
            <span class="rounded-full bg-white/10 px-3 py-1">{{ $villages->count() }} desa</span>
        </div>
    </section>

    <form method="GET" action="{{ route('katalog.index') }}" class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6">
        <div class="sm:col-span-2">
            <label for="q" class="text-xs font-medium text-slate-500">Cari nama atau alamat</label>
            <input id="q" name="q" value="{{ $search }}" placeholder="Contoh: Sirnabaya"
                   class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
        </div>
        <div>
            <label for="village" class="text-xs font-medium text-slate-500">Desa</label>
            <select id="village" name="village" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua desa</option>
                @foreach ($villages as $item)
                    <option value="{{ $item }}" @selected($village === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="category" class="text-xs font-medium text-slate-500">Kategori</label>
            <select id="category" name="category" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua kategori</option>
                @foreach (['umum' => 'Umum', 'putra' => 'Putra', 'putri' => 'Putri'] as $value => $label)
                    <option value="{{ $value }}" @selected($category === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="text-xs font-medium text-slate-500">Status kamar</label>
            <select id="status" name="status" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua status</option>
                <option value="kosong" @selected($status === 'kosong')>Ada kamar kosong</option>
                <option value="terisi" @selected($status === 'terisi')>Terisi</option>
                <option value="belum" @selected($status === 'belum')>Belum ada data kamar</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <div class="flex-1">
                <label for="min_price" class="text-xs font-medium text-slate-500">Harga min.</label>
                <input id="min_price" name="min_price" type="number" min="0" value="{{ $minPrice }}" placeholder="0"
                       class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div class="flex-1">
                <label for="max_price" class="text-xs font-medium text-slate-500">Harga maks.</label>
                <input id="max_price" name="max_price" type="number" min="0" value="{{ $maxPrice }}" placeholder="2000000"
                       class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
        </div>
        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
            <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Cari kos</button>
            <a href="{{ route('katalog.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="mt-8 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-slate-900">Hasil pencarian</h2>
        <span class="text-sm text-slate-500">{{ $kos->total() }} kos</span>
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($kos as $item)
            <x-kos-card :kos="$item" />
        @empty
            <div class="sm:col-span-2 lg:col-span-3">
                <x-empty-state title="Tidak ada kos yang cocok" message="Ubah kata kunci atau filter, lalu coba lagi." />
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $kos->links() }}
    </div>
@endsection

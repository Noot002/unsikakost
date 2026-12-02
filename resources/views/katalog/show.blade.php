@extends('layouts.public')

@section('title', $kos->name.' — UnsikaKost')

@section('content')
    @php
        $minPrice = $kos->kamar->min('price');
        $kamarKosong = $kos->kamar->where('status', 'kosong')->count();
    @endphp

    <a href="{{ route('katalog.index') }}" class="text-sm text-teal-700 hover:underline">&larr; Kembali ke katalog</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-bold text-slate-900">{{ $kos->name }}</h1>
                            <x-status-badge :status="$kos->isVerified() ? 'verified' : 'unverified'" />
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $kos->categoryLabel() }} · {{ $kos->village }}</p>
                    </div>
                    @auth
                        @if (auth()->id() === $kos->owner_id)
                            <a href="{{ route('pemilik.kos.edit', $kos) }}" class="rounded-lg border border-teal-200 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-50">
                                Edit kos
                            </a>
                        @endif
                    @endauth
                </div>

                <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $kos->address }}</p>
                @if ($kos->description)
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $kos->description }}</p>
                @endif

                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-slate-50 p-3">
                        <div class="text-xs text-slate-500">Harga mulai</div>
                        <div class="mt-1 font-semibold text-slate-900">
                            {{ $minPrice === null ? 'Belum tersedia' : 'Rp '.number_format((int) $minPrice, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3">
                        <div class="text-xs text-slate-500">Kamar terdaftar</div>
                        <div class="mt-1 font-semibold text-slate-900">{{ $kos->kamar->count() }}</div>
                    </div>
                    <div class="rounded-lg bg-slate-50 p-3">
                        <div class="text-xs text-slate-500">Kamar kosong</div>
                        <div class="mt-1 font-semibold text-slate-900">{{ $kamarKosong }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Daftar kamar</h2>
                @if ($kos->kamar->isEmpty())
                    <div class="mt-4">
                        <x-empty-state title="Belum ada data kamar" message="Pemilik belum mengisi harga dan status kamar untuk kos ini." />
                    </div>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-3 py-2">Nomor</th>
                                    <th class="px-3 py-2">Tipe</th>
                                    <th class="px-3 py-2">Harga</th>
                                    <th class="px-3 py-2">Fasilitas</th>
                                    <th class="px-3 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($kos->kamar as $kamar)
                                    <tr>
                                        <td class="px-3 py-2 font-medium text-slate-900">{{ $kamar->number }}</td>
                                        <td class="px-3 py-2 capitalize text-slate-600">{{ $kamar->type }}</td>
                                        <td class="px-3 py-2 text-slate-600">{{ $kamar->priceLabel() }}</td>
                                        <td class="px-3 py-2 text-slate-600">{{ $kamar->facilities ?: '—' }}</td>
                                        <td class="px-3 py-2"><x-status-badge :status="$kamar->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-900">Kontak pemilik</h2>
                <p class="mt-2 text-lg font-semibold tracking-wide text-slate-800">{{ $kos->contact_masked ?: 'Belum tersedia' }}</p>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Kontak disamarkan untuk demo. Pemilik dapat mengganti kontak melalui dashboard.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-900">Pemilik</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $kos->owner?->name ?? '—' }}</p>
            </div>

            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-5 text-sm text-teal-800">
                <p class="font-semibold">Catatan data</p>
                <p class="mt-2 leading-relaxed">Harga dan status kamar berasal dari pemilik. Data yang kosong ditampilkan sebagai “Belum tersedia”, bukan angka perkiraan.</p>
            </div>
        </aside>
    </div>
@endsection

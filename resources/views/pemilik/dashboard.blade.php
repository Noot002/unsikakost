@extends('layouts.dashboard')

@section('content')
    @php
        $rupiah = fn ($value) => 'Rp '.number_format((int) $value, 0, ',', '.');
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Pemilik</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan kos, kamar, dan pembayaran yang Anda kelola.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pemilik.kos.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Tambah kos</a>
            <a href="{{ route('pemilik.transaksi.create') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Catat pembayaran</a>
        </div>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-stat-card label="Kos" :value="$stats['kos']" />
        <x-stat-card label="Kamar" :value="$stats['kamar']" />
        <x-stat-card label="Kamar kosong" :value="$stats['kosong']" />
        <x-stat-card label="Kamar terisi" :value="$stats['terisi']" />
        <x-stat-card label="Pemasukan lunas" :value="$rupiah($pemasukan)" :hint="$pending.' transaksi pending'" />
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h2 class="font-semibold text-slate-900">Transaksi terbaru</h2>
            <a href="{{ route('pemilik.transaksi.index') }}" class="text-sm text-teal-700 hover:underline">Lihat semua</a>
        </div>
        @if ($recent->isEmpty())
            <div class="p-4">
                <x-empty-state title="Belum ada transaksi" message="Catat pembayaran pertama setelah kamar dan penghuni tersedia." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-2">Periode</th>
                            <th class="px-4 py-2">Penghuni</th>
                            <th class="px-4 py-2">Kamar</th>
                            <th class="px-4 py-2">Jenis</th>
                            <th class="px-4 py-2">Nominal</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recent as $item)
                            <tr>
                                <td class="px-4 py-2 text-slate-600">{{ $item->periode?->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-slate-800">{{ $item->penghuni?->name ?? '—' }}</td>
                                <td class="px-4 py-2 text-slate-600">{{ $item->kamar?->kos?->name }} · {{ $item->kamar?->number }}</td>
                                <td class="px-4 py-2 capitalize text-slate-600">{{ $item->jenisLabel() }}</td>
                                <td class="px-4 py-2 font-medium text-slate-800">{{ $item->amountLabel() }}</td>
                                <td class="px-4 py-2"><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

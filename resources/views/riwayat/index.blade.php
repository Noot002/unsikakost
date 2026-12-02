@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Riwayat Pembayaran</h1>
            <p class="mt-1 text-sm text-slate-500">Hanya transaksi yang tertaut ke akun Anda yang ditampilkan.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Cari kos</a>
    </div>

    @if ($transaksi->isEmpty())
        <div class="mt-6">
            <x-empty-state title="Belum ada riwayat" message="Minta pemilik kos menautkan akun Anda ke data penghuni agar riwayat muncul di sini." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Kos / Kamar</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Jatuh tempo</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transaksi as $item)
                        <tr>
                            <td class="px-4 py-3 text-slate-600">{{ $item->periode?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-800">
                                {{ $item->kamar?->kos?->name ?? '—' }}
                                <span class="text-slate-400">·</span> {{ $item->kamar?->number ?? '—' }}
                            </td>
                            <td class="px-4 py-3 capitalize text-slate-600">{{ $item->jenisLabel() }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->amountLabel() }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->due_date?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $transaksi->links() }}</div>
    @endif
@endsection

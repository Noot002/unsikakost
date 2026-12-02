@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Transaksi</h1>
            <p class="mt-1 text-sm text-slate-500">Catat sewa, listrik, air, atau biaya lain. Total sewa dihitung otomatis.</p>
        </div>
        <a href="{{ route('pemilik.transaksi.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Catat transaksi</a>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap items-end gap-2">
        <div>
            <label for="status" class="text-xs font-medium text-slate-500">Status</label>
            <select id="status" name="status" class="mt-1 rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="lunas" @selected($status === 'lunas')>Lunas</option>
            </select>
        </div>
        <div>
            <label for="jenis" class="text-xs font-medium text-slate-500">Jenis</label>
            <select id="jenis" name="jenis" class="mt-1 rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua</option>
                @foreach (['sewa' => 'Sewa', 'listrik' => 'Listrik', 'air' => 'Air', 'lain' => 'Lain'] as $value => $label)
                    <option value="{{ $value }}" @selected($jenis === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Terapkan</button>
    </form>

    @if ($transaksi->isEmpty())
        <div class="mt-5">
            <x-empty-state title="Belum ada transaksi" message="Tambahkan penghuni dan kamar, lalu catat pembayaran pertama." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Penghuni</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transaksi as $item)
                        <tr>
                            <td class="px-4 py-3 text-slate-600">{{ $item->periode?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->penghuni?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->kamar?->kos?->name }} · {{ $item->kamar?->number }}</td>
                            <td class="px-4 py-3 capitalize text-slate-600">{{ $item->jenisLabel() }}</td>
                            <td class="px-4 py-3 text-slate-800">{{ $item->amountLabel() }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-end gap-2 text-sm">
                                    @if ($item->status === 'pending')
                                        <form method="POST" action="{{ route('pemilik.transaksi.lunas', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-md bg-emerald-50 px-2 py-1 text-emerald-700 hover:bg-emerald-100">Lunasi</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('pemilik.transaksi.edit', $item) }}" class="text-slate-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('pemilik.transaksi.destroy', $item) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $transaksi->links() }}</div>
    @endif
@endsection

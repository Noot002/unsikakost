@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pemilik.kos.index') }}" class="text-sm text-teal-700 hover:underline">&larr; Kos saya</a>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Kamar · {{ $kos->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui status kamar agar katalog menampilkan ketersediaan terbaru.</p>
        </div>
        <a href="{{ route('pemilik.kos.kamar.create', $kos) }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Tambah kamar</a>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap items-end gap-2">
        <div>
            <label for="status" class="text-xs font-medium text-slate-500">Filter status</label>
            <select id="status" name="status" class="mt-1 rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua</option>
                <option value="kosong" @selected($status === 'kosong')>Kosong</option>
                <option value="terisi" @selected($status === 'terisi')>Terisi</option>
                <option value="tidak_tersedia" @selected($status === 'tidak_tersedia')>Belum tersedia</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Terapkan</button>
    </form>

    @if ($kamar->isEmpty())
        <div class="mt-5">
            <x-empty-state title="Belum ada kamar" message="Tambahkan kamar beserta harga dan statusnya." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nomor</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Fasilitas</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($kamar as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->number }}</td>
                            <td class="px-4 py-3 capitalize text-slate-600">{{ $item->type }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->priceLabel() }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \Illuminate\Support\Str::limit($item->facilities, 45) ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$item->status" />
                                    <form method="POST" action="{{ route('pemilik.kos.kamar.status', [$kos, $item]) }}" class="flex items-center gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="rounded-md border-slate-300 text-xs focus:border-teal-600 focus:ring-teal-600">
                                            <option value="kosong" @selected($item->status === 'kosong')>Kosong</option>
                                            <option value="terisi" @selected($item->status === 'terisi')>Terisi</option>
                                            <option value="tidak_tersedia" @selected($item->status === 'tidak_tersedia')>Belum tersedia</option>
                                        </select>
                                        <button type="submit" class="rounded-md bg-slate-100 px-2 py-1 text-xs text-slate-700 hover:bg-slate-200">Ubah</button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-3 text-sm">
                                    <a href="{{ route('pemilik.kos.kamar.edit', [$kos, $item]) }}" class="text-slate-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('pemilik.kos.kamar.destroy', [$kos, $item]) }}" onsubmit="return confirm('Hapus kamar ini?')">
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
        <div class="mt-4">{{ $kamar->links() }}</div>
    @endif
@endsection

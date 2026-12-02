@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kos Saya</h1>
            <p class="mt-1 text-sm text-slate-500">Kos baru menunggu verifikasi admin sebelum tampil di katalog.</p>
        </div>
        <a href="{{ route('pemilik.kos.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Tambah kos</a>
    </div>

    @if ($kos->isEmpty())
        <div class="mt-6">
            <x-empty-state title="Belum ada kos" message="Tambahkan kos pertama, lalu lengkapi kamar dan kontaknya." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama kos</th>
                        <th class="px-4 py-3">Desa</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($kos as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $item->name }}</div>
                                <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->address, 60) }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->village }}</td>
                            <td class="px-4 py-3 capitalize text-slate-600">{{ $item->category }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->kamar_count }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$item->isVerified() ? 'verified' : 'unverified'" /></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-3 text-sm">
                                    <a href="{{ route('pemilik.kos.kamar.index', $item) }}" class="text-teal-700 hover:underline">Kamar</a>
                                    <a href="{{ route('pemilik.kos.edit', $item) }}" class="text-slate-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('pemilik.kos.destroy', $item) }}" onsubmit="return confirm('Hapus kos ini?')">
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
        <div class="mt-4">{{ $kos->links() }}</div>
    @endif
@endsection

@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Penghuni</h1>
            <p class="mt-1 text-sm text-slate-500">Data pribadi ditampilkan tersamar. Gunakan edit untuk melihat data lengkap.</p>
        </div>
        <a href="{{ route('pemilik.penghuni.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Tambah penghuni</a>
    </div>

    @if ($penghuni->isEmpty())
        <div class="mt-6">
            <x-empty-state title="Belum ada penghuni" message="Tambahkan kamar, lalu daftarkan penghuni yang menempatinya." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">NIK</th>
                        <th class="px-4 py-3">No HP</th>
                        <th class="px-4 py-3">Kamar</th>
                        <th class="px-4 py-3">Akun</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($penghuni as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ \Illuminate\Support\Str::mask($item->nik, '*', 4, 8) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ substr($item->phone, 0, 4).'****'.substr($item->phone, -3) }}</td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->kamar?->kos?->name }} · {{ $item->kamar?->number }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->user?->email ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-3 text-sm">
                                    <a href="{{ route('pemilik.penghuni.edit', $item) }}" class="text-slate-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('pemilik.penghuni.destroy', $item) }}" onsubmit="return confirm('Hapus penghuni ini?')">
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
        <div class="mt-4">{{ $penghuni->links() }}</div>
    @endif
@endsection

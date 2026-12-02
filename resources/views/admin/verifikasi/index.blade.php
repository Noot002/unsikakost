@extends('layouts.dashboard')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Kos</h1>
            <p class="mt-1 text-sm text-slate-500">Kos baru tidak tampil di katalog sampai disetujui admin.</p>
        </div>
        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">{{ $verifiedCount }} kos terverifikasi</span>
    </div>

    @if ($pending->isEmpty())
        <div class="mt-6">
            <x-empty-state title="Tidak ada kos menunggu" message="Semua kos yang diajukan pemilik sudah ditinjau." />
        </div>
    @else
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kos</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3">Desa</th>
                        <th class="px-4 py-3">Diajukan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($pending as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ $item->name }}</div>
                                <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->address, 70) }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->owner?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->village }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $item->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.verifikasi.approve', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-md bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">Setujui</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pending->links() }}</div>
    @endif
@endsection

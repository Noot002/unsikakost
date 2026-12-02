@props(['kos'])

@php
    $minPrice = $kos->kamar_min_price ?? ($kos->kamar->min('price') ?? null);
    $kamarCount = $kos->kamar_count ?? $kos->kamar->count();
    $kosongCount = $kos->kamar_kosong_count ?? $kos->kamar->where('status', 'kosong')->count();
@endphp

<a href="{{ route('katalog.show', $kos) }}" class="group block overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="flex h-28 items-center justify-center bg-gradient-to-br from-teal-600 to-teal-900 text-2xl font-bold text-teal-50">
        {{ \Illuminate\Support\Str::of($kos->name)->substr(0, 2)->upper() }}
    </div>
    <div class="p-4">
        <div class="flex items-start justify-between gap-2">
            <h3 class="line-clamp-2 font-semibold text-slate-900 group-hover:text-teal-700">{{ $kos->name }}</h3>
            <span class="rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700">{{ $kos->categoryLabel() }}</span>
        </div>
        <p class="mt-1 text-sm text-slate-500">{{ $kos->village }}</p>
        <div class="mt-3 flex items-center justify-between text-sm">
            <span class="font-semibold text-slate-900">
                {{ $minPrice === null ? 'Belum tersedia' : 'Rp '.number_format((int) $minPrice, 0, ',', '.') }}
            </span>
            <span class="text-slate-500">{{ $kamarCount }} kamar · {{ $kosongCount }} kosong</span>
        </div>
    </div>
</a>

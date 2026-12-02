@props(['title' => 'Belum ada data', 'message' => null])

<div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
    <div class="text-base font-semibold text-slate-700">{{ $title }}</div>
    @if ($message)
        <p class="mt-2 text-sm text-slate-500">{{ $message }}</p>
    @endif
</div>

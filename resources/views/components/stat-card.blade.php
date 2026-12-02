@props(['label', 'value', 'hint' => null])

<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="text-sm text-slate-500">{{ $label }}</div>
    <div class="mt-1 text-2xl font-bold text-slate-900">{{ $value }}</div>
    @if ($hint)
        <div class="mt-1 text-xs text-slate-400">{{ $hint }}</div>
    @endif
</div>

@props(['label', 'value' => 0, 'hint' => null, 'tone' => 'teal', 'href' => null])

@php
    $tones = [
        'teal' => 'text-teal-300 border-teal-500/30 bg-teal-500/10',
        'amber' => 'text-amber-300 border-amber-500/30 bg-amber-500/10',
        'red' => 'text-rose-300 border-rose-500/30 bg-rose-500/10',
        'blue' => 'text-sky-300 border-sky-500/30 bg-sky-500/10',
        'slate' => 'text-slate-300 border-slate-500/30 bg-slate-500/10',
    ];
    $toneClass = $tones[$tone] ?? $tones['teal'];
@endphp

<div class="ops-panel group relative overflow-hidden rounded-2xl border border-slate-700/50 bg-[#121c2e]/75 p-5 shadow-lg shadow-black/10 transition hover:border-slate-600/70 hover:bg-[#152033]">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-teal-400/40 to-transparent"></div>
    <div class="flex items-start justify-between gap-3">
        <p class="font-mono text-[11px] font-medium uppercase tracking-[0.22em] text-slate-400/90">{{ $label }}</p>
        <span class="inline-flex h-6 items-center rounded-md border px-2 font-mono text-[10px] uppercase tracking-wider {{ $toneClass }}">live</span>
    </div>
    <div class="mt-4 flex items-end gap-2">
        <p class="text-3xl font-semibold tracking-tight text-white sm:text-4xl" data-count="{{ (int) $value }}">{{ number_format((int) $value) }}</p>
    </div>
    @if ($hint)
        <p class="mt-3 text-xs leading-relaxed text-slate-400/90">{{ $hint }}</p>
    @endif
    @if ($href)
        <a href="{{ $href }}" class="mt-3 inline-flex text-xs font-semibold text-teal-300 hover:text-teal-200">{{ __('dashboard.open_link') }} →</a>
    @endif
</div>

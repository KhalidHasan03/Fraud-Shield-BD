@props(['title', 'subtitle' => null, 'action' => null, 'actionLabel' => null])

<section class="ops-panel relative overflow-hidden rounded-2xl border border-slate-700/50 bg-[#121c2e]/75 shadow-lg shadow-black/10">
    <div class="flex items-start justify-between gap-4 border-b border-slate-700/50 bg-[#0f1828]/40 px-5 py-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-400 shadow-[0_0_10px_rgba(45,212,191,0.9)]"></span>
                <h2 class="text-sm font-semibold tracking-tight text-white">{{ $title }}</h2>
            </div>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-400/90">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($action && $actionLabel)
            <a href="{{ $action }}" class="shrink-0 text-xs font-semibold text-teal-300 hover:text-teal-200">{{ $actionLabel }} →</a>
        @endif
    </div>
    <div class="p-5">
        {{ $slot }}
    </div>
</section>

@props(['title', 'subtitle' => null])

<div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-2xl shadow-black/30 backdrop-blur backdrop-blur-xl sm:p-8">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-teal-500 via-teal-400 to-sky-400"></div>
    <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
    <div class="mb-7">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-300 transition hover:text-teal-200">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ __('ui.nav.home') }}
        </a>
        <div class="mt-5 flex items-center gap-3">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-500/15 text-teal-300 ring-1 ring-teal-400/30">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-500">{{ __('ui.brand') }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
            </div>
        </div>
        @if ($subtitle)
            <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $subtitle }}</p>
        @endif
    </div>

    {{ $slot }}
</div>

@php
    $badgeClasses = match ($result->band) {
        'high' => 'border-rose-200 bg-rose-50 text-rose-800',
        'moderate' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    };
@endphp

<x-layouts.app :title="__('numbers.result_title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('numbers.result_eyebrow') }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $result->masked }}</h1>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $badgeClasses }}">
                    {{ __('numbers.statuses.'.$result->status) }}
                </span>
                <span class="inline-flex items-center rounded-full border border-white/10 px-3 py-1 text-xs font-semibold text-slate-700 dark:text-slate-300">
                    {{ __('numbers.types.'.$result->type) }}
                </span>
            </div>

            <p class="mt-5 text-base leading-relaxed text-slate-700 dark:text-slate-300">{{ $result->message }}</p>

            @if ($result->lastReportedAt)
                <p class="mt-2 text-sm text-slate-400">
                    {{ __('numbers.last_reported') }}: {{ $result->lastReportedAt->translatedFormat('d M Y') }}
                </p>
            @endif

            <div class="mt-8 rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-900 dark:text-amber-100">
                {{ __('numbers.disclaimer') }}
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('numbers.check') }}" class="inline-flex items-center justify-center rounded-xl bg-teal-500 px-5 py-2.5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400">
                    {{ __('numbers.check_another') }}
                </a>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center rounded-xl border border-white/10 px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 transition hover:bg-white/[0.04]">
                    {{ __('numbers.report_cta') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>

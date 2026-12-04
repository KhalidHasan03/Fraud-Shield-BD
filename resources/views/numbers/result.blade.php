@php
    $badgeClasses = match ($result->band) {
        'high' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800/60 dark:bg-rose-900/30 dark:text-rose-200',
        'moderate' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/60 dark:bg-amber-900/30 dark:text-amber-200',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-900/30 dark:text-emerald-200',
    };
@endphp

<x-layouts.app :title="__('numbers.result_title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <p class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('numbers.result_eyebrow') }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ $result->masked }}</h1>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $badgeClasses }}">
                    {{ __('numbers.statuses.'.$result->status) }}
                </span>
                <span class="inline-flex items-center rounded-full border border-navy-200 px-3 py-1 text-xs font-semibold text-navy-600 dark:border-navy-700 dark:text-navy-300">
                    {{ __('numbers.types.'.$result->type) }}
                </span>
            </div>

            <p class="mt-5 text-base leading-relaxed text-navy-700 dark:text-navy-200">{{ $result->message }}</p>

            @if ($result->lastReportedAt)
                <p class="mt-2 text-sm text-navy-500 dark:text-navy-300">
                    {{ __('numbers.last_reported') }}: {{ $result->lastReportedAt->translatedFormat('d M Y') }}
                </p>
            @endif

            <div class="mt-8 rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-900 dark:border-amber-700/40 dark:bg-amber-900/20 dark:text-amber-100">
                {{ __('numbers.disclaimer') }}
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('numbers.check') }}" class="inline-flex items-center justify-center rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    {{ __('numbers.check_another') }}
                </a>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center rounded-xl border border-navy-200 px-5 py-2.5 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-950">
                    {{ __('numbers.report_cta') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>

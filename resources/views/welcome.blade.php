<x-layouts.app>
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(60%_50%_at_50%_0%,rgba(14,165,164,0.16),transparent_70%)]"></div>
        <div class="absolute inset-x-0 top-0 -z-10 h-px bg-gradient-to-r from-transparent via-teal-500/40 to-transparent"></div>

        <div class="mx-auto grid max-w-7xl gap-12 px-4 pb-16 pt-14 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:px-8 lg:pb-24 lg:pt-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>
                    {{ __('ui.hero.eyebrow') }}
                </span>

                <h1 class="mt-5 text-4xl font-bold leading-[1.1] tracking-tight text-slate-900 dark:text-white sm:text-5xl lg:text-6xl">
                    {{ __('ui.hero.title') }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-700 dark:text-slate-300 sm:text-lg">
                    {{ __('ui.hero.subtitle') }}
                </p>

                <form id="check" method="POST" action="{{ route('numbers.lookup') }}" class="mt-8 rounded-2xl border border-white/10 bg-white/[0.05] p-2 shadow-xl shadow-black/20 backdrop-blur">
                    @csrf
                    <x-error-summary />
                    <label for="number" class="sr-only">{{ __('ui.hero.search_label') }}</label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                            </svg>
                            <input id="number" name="number" type="tel" inputmode="tel" autocomplete="off"
                                   placeholder="{{ __('ui.hero.search_placeholder') }}"
                                   class="h-12 w-full rounded-xl border border-transparent bg-white/[0.04] pl-11 pr-4 text-base font-medium text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:bg-white/[0.07] focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                        </div>
                        <button type="submit" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                            {{ __('ui.hero.search_button') }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </form>

                @error('number')
                    <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                @enderror

                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                    <a href="{{ route('reports.create') }}" class="inline-flex items-center gap-1.5 font-semibold text-teal-300 hover:text-teal-200">
                        {{ __('ui.hero.report_button') }}
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <span class="inline-flex items-center gap-1.5 text-slate-500">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/><path d="m8.8 12.2 2.1 2.1 4.3-4.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ app()->getLocale() === 'bn' ? 'গোপনীয়তা সুরক্ষিত' : 'Privacy protected' }}
                    </span>
                </div>

                <p class="mt-6 max-w-xl rounded-xl border border-amber-200/70 bg-amber-50/70 px-4 py-3 text-xs leading-relaxed text-amber-900 dark:text-amber-100">
                    {{ __('ui.hero.trust_note') }}
                </p>
            </div>

            <div class="relative">
                <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-2xl shadow-black/30 backdrop-blur">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('ui.states.title') }}</p>
                            <p class="mt-1 text-lg font-semibold text-slate-900 dark:text-white">{{ app()->getLocale() === 'bn' ? 'স্বচ্ছ ও দায়বদ্ধ' : 'Clear and accountable' }}</p>
                        </div>
                        <span class="rounded-lg bg-teal-50 p-2 text-teal-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-4"/><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </div>

                    <ul class="mt-5 space-y-3">
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 p-3">
                            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('ui.states.no_reports') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-400">{{ __('ui.states.no_reports_desc') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 p-3">
                            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-amber-50 text-amber-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('ui.states.reported') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-400">{{ __('ui.states.reported_desc') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 p-3">
                            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-sky-50 text-sky-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('ui.states.under_review') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-400">{{ __('ui.states.under_review_desc') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-white/10 p-3">
                            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-rose-50 text-rose-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8v4M12 16h.01" stroke-linecap="round"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('ui.states.verified') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-400">{{ __('ui.states.verified_desc') }}</p>
                            </div>
                        </li>
                    </ul>

                    <p class="mt-4 text-center text-[11px] leading-relaxed text-slate-500">
                        {{ app()->getLocale() === 'bn' ? 'রিপোর্ট = অভিযোগ। রায় নয়।' : 'Report = allegation. Not a verdict.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="learn" class="border-y border-white/10 bg-[#070d18]/60 py-16 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('ui.modules.title') }}</h2>
                <p class="mt-3 text-base leading-relaxed text-slate-400">{{ __('ui.modules.subtitle') }}</p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <article class="group relative rounded-2xl border border-white/10 bg-white/[0.04] backdrop-blur p-6 transition hover:-translate-y-0.5 hover:border-teal-400/30 hover:bg-white/[0.07]">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-500/10 text-teal-300 ring-1 ring-teal-400/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">{{ __('ui.modules.check_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('ui.modules.check_desc') }}</p>
                </article>

                <article class="group relative rounded-2xl border border-white/10 bg-white/[0.04] backdrop-blur p-6 transition hover:-translate-y-0.5 hover:border-teal-400/30 hover:bg-white/[0.07]">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-500/10 text-teal-300 ring-1 ring-teal-400/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">{{ __('ui.modules.report_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('ui.modules.report_desc') }}</p>
                </article>

                <article class="group relative rounded-2xl border border-white/10 bg-white/[0.04] backdrop-blur p-6 transition hover:-translate-y-0.5 hover:border-teal-400/30 hover:bg-white/[0.07]">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-teal-500/10 text-teal-300 ring-1 ring-teal-400/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3 8-8" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9" stroke-linecap="round"/></svg>
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">{{ __('ui.modules.track_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('ui.modules.track_desc') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section id="report" class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/[0.04] backdrop-blur">
                <div class="grid gap-8 p-8 sm:p-10 lg:grid-cols-[1fr_auto] lg:items-center">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('ui.help.title') }}</h2>
                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ __('ui.help.subtitle') }}</p>
                        <ul class="mt-6 grid gap-3 text-sm text-slate-800 dark:text-slate-200 sm:grid-cols-2">
                            @foreach (['step1', 'step2', 'step3', 'step4'] as $step)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-teal-500/20 text-teal-300">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </span>
                                    {{ __('ui.help.'.$step) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div id="help" class="flex flex-col gap-3">
                        <a href="{{ route('reports.create') }}" class="fs-btn-primary">
                            {{ __('ui.hero.report_button') }}
                        </a>
                        <a href="{{ route('reports.track') }}" class="inline-flex h-12 items-center justify-center rounded-xl border border-slate-300 bg-white px-6 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 dark:border-white/25 dark:bg-transparent dark:text-white dark:hover:bg-white/10">
                            {{ __('ui.help.cta') }}
                        </a>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                {{ app()->getLocale() === 'bn'
                    ? 'প্ল্যাটফর্মের ভিত্তি চালু হয়েছে। রিপোর্ট ও কেস মডিউল ধাপে ধাপে উন্মোচিত হচ্ছে।'
                    : 'The platform foundation is live. Reporting and case modules are being rolled out in phases.' }}
            </p>
        </div>
    </section>
</x-layouts.app>

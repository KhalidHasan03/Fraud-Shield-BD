@php
    $number = (string) ($data['number'] ?? '');
    $maskedNumber = strlen($number) > 7 ? substr($number, 0, 3).'****'.substr($number, -4) : $number;
@endphp

<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <h1 class="text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('report.step3_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ __('report.review_intro') }}</p>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 3])
            </div>

            <dl class="mt-8 space-y-4 rounded-2xl border border-navy-100 p-5 dark:border-navy-800">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_incident') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-navy-900 dark:text-white">{{ __('report.types.'.$data['incident_type']) }}</dd>
                    <dd class="mt-1 text-sm text-navy-600 dark:text-navy-200">{{ $data['title'] }}</dd>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ $data['description'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_number') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-navy-900 dark:text-white">{{ $maskedNumber }}</dd>
                </div>
                @if (! empty($locationLabel))
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_location') }}</dt>
                        <dd class="mt-1 text-sm text-navy-700 dark:text-navy-200">{{ $locationLabel }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_contact') }}</dt>
                    <dd class="mt-1 text-sm text-navy-700 dark:text-navy-200">{{ $data['contact_name'] }} · {{ $data['contact_email'] }}</dd>
                    @if (! empty($data['contact_phone']))
                        <dd class="mt-0.5 text-sm text-navy-500 dark:text-navy-300">{{ $data['contact_phone'] }}</dd>
                    @endif
                </div>
            </dl>

            <p class="mt-5 rounded-xl border border-amber-200/70 bg-amber-50/70 px-4 py-3 text-xs leading-relaxed text-amber-900 dark:border-amber-700/40 dark:bg-amber-900/20 dark:text-amber-100">
                {{ __('report.review_disclaimer') }}
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('reports.contact') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-navy-200 px-5 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-950">{{ __('report.back') }}</a>
                <form method="POST" action="{{ route('reports.submit') }}">
                    @csrf
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">{{ __('report.submit') }}</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>

@php
    $number = (string) ($data['number'] ?? '');
    $maskedNumber = strlen($number) > 7 ? substr($number, 0, 3).'****'.substr($number, -4) : $number;
@endphp

<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <span class="fs-eyebrow">{{ __('report.eyebrow') }}</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('report.step3_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('report.review_intro') }}</p>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 3])
            </div>

            <dl class="mt-8 space-y-4 rounded-2xl border border-white/10 p-5">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('report.review_incident') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ __('report.types.'.$data['incident_type']) }}</dd>
                    <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $data['title'] }}</dd>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $data['description'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('report.review_number') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ $maskedNumber }}</dd>
                </div>
                @if (! empty($locationLabel))
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('report.review_location') }}</dt>
                        <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $locationLabel }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('report.review_contact') }}</dt>
                    <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $data['contact_name'] }} · {{ $data['contact_email'] }}</dd>
                    @if (! empty($data['contact_phone']))
                        <dd class="mt-0.5 text-sm text-slate-400">{{ $data['contact_phone'] }}</dd>
                    @endif
                </div>
            </dl>

            <p class="mt-5 rounded-xl border border-amber-400/25 bg-amber-500/10 px-4 py-3 text-xs leading-relaxed text-amber-200 dark:text-amber-200">
                {{ __('report.review_disclaimer') }}
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('reports.contact') }}" class="fs-btn-secondary">{{ __('report.back') }}</a>
                <form method="POST" action="{{ route('reports.submit') }}">
                    @csrf
                    <button type="submit" class="fs-btn-primary">{{ __('report.submit') }}</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>

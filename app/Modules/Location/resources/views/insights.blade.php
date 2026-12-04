@php
    $visible = array_values(array_filter($groups, static fn (array $group): bool => $group['count'] !== null));
@endphp

<x-layouts.app :title="__('location::insights.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800 dark:border-teal-800/60 dark:bg-teal-900/30 dark:text-teal-200">
                {{ __('location::insights.eyebrow') }}
            </span>

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('location::insights.title') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ __('location::insights.intro') }}</p>

            <div class="mt-8 overflow-hidden rounded-2xl border border-navy-100 dark:border-navy-800">
                <table class="min-w-full divide-y divide-navy-100 text-left text-sm dark:divide-navy-800">
                    <thead class="bg-navy-50/60 text-xs uppercase tracking-widest text-navy-500 dark:bg-navy-950/60 dark:text-navy-300">
                        <tr>
                            <th class="px-4 py-3 font-semibold">{{ __('location::insights.region') }}</th>
                            <th class="px-4 py-3 text-right font-semibold">{{ __('location::insights.reports') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy-100 dark:divide-navy-800">
                        @forelse ($visible as $group)
                            <tr>
                                <td class="px-4 py-3 font-medium text-navy-800 dark:text-navy-100">{{ $group['division']->displayName() }}</td>
                                <td class="px-4 py-3 text-right text-navy-700 dark:text-navy-200">{{ $group['count'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-6 text-center text-navy-500 dark:text-navy-300">{{ __('location::insights.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mt-4 rounded-xl border border-amber-200/70 bg-amber-50/70 px-4 py-3 text-xs leading-relaxed text-amber-900 dark:border-amber-700/40 dark:bg-amber-900/20 dark:text-amber-100">
                {{ __('location::insights.suppressed', ['minimum' => $minimum]) }}
            </p>

            <p class="mt-3 text-xs leading-relaxed text-navy-500 dark:text-navy-300">
                {{ __('location::insights.privacy') }}
            </p>
        </div>
    </section>
</x-layouts.app>

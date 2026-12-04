<x-layouts.app :title="__('auth.dashboard_title')">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <x-session-status />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-teal-700 dark:text-teal-300">{{ __('ui.brand') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl dark:text-white">{{ __('auth.dashboard_title') }}</h1>
                <p class="mt-2 text-sm text-navy-500 dark:text-navy-300">{{ __('auth.dashboard_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('notifications.index') }}" class="inline-flex h-10 items-center rounded-xl border border-navy-200 px-4 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-900">{{ __('notifications::index.title') }}</a>
                <a href="{{ route('profile.edit') }}" class="inline-flex h-10 items-center rounded-xl border border-navy-200 px-4 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-900">{{ __('auth.edit_profile') }}</a>
                <a href="{{ route('reports.create') }}" class="inline-flex h-10 items-center rounded-xl bg-teal-600 px-4 text-sm font-semibold text-white transition hover:bg-teal-700">{{ __('auth.start_report') }}</a>
            </div>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-navy-100 bg-white p-5 dark:border-navy-800 dark:bg-navy-900">
                <p class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('auth.my_reports') }}</p>
                <p class="mt-2 text-3xl font-bold text-navy-900 dark:text-white">0</p>
                <p class="mt-2 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('auth.my_reports_empty') }}</p>
            </div>
            <div class="rounded-2xl border border-navy-100 bg-white p-5 dark:border-navy-800 dark:bg-navy-900">
                <p class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('auth.open_cases') }}</p>
                <p class="mt-2 text-3xl font-bold text-navy-900 dark:text-white">0</p>
                <p class="mt-2 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('auth.open_cases_empty') }}</p>
            </div>
            <div class="rounded-2xl border border-navy-100 bg-white p-5 sm:col-span-2 lg:col-span-1 dark:border-navy-800 dark:bg-navy-900">
                <p class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('auth.privacy_status') }}</p>
                <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ app()->getLocale() === 'bn' ? 'সুরক্ষিত' : 'Protected' }}
                </p>
                <p class="mt-2 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('auth.privacy_status_text') }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-2xl border border-navy-100 bg-white p-5 dark:border-navy-800 dark:bg-navy-900">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-navy-900 dark:text-white">{{ $user->name }}</p>
                    <p class="text-xs text-navy-500 dark:text-navy-300">{{ $user->email }} · {{ strtoupper($user->locale) }} · {{ $user->timezone }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">{{ __('auth.edit_profile') }}</a>
            </div>
        </div>
    </div>
</x-layouts.app>

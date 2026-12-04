<x-layouts.app :title="__('report.track_title')">
    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <h1 class="text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('report.track_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ __('report.track_subtitle') }}</p>

            @if (session('status'))
                <div class="mt-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800/60 dark:bg-teal-900/30 dark:text-teal-100">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('reports.track.send') }}" class="mt-6 space-y-5">
                @csrf
                <x-error-summary />
                <div>
                    <label for="reference" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.track_reference') }}</label>
                    <input id="reference" name="reference" type="text" required maxlength="40" value="{{ old('reference') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm uppercase tracking-wider text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @error('reference')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.track_email') }}</label>
                    <input id="email" name="email" type="email" required maxlength="180" value="{{ old('email') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @error('email')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('report.track_send') }}
                </button>
            </form>

            <p class="mt-4 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('report.track_note') }}</p>
        </div>
    </section>
</x-layouts.app>

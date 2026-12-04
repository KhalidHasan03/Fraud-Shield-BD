<x-layouts.app :title="__('numbers.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800 dark:border-teal-800/60 dark:bg-teal-900/30 dark:text-teal-200">
                {{ __('numbers.eyebrow') }}
            </span>

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('numbers.title') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ __('numbers.subtitle') }}</p>

            <form method="POST" action="{{ route('numbers.lookup') }}" class="mt-6">
                @csrf
                <x-error-summary />
                <label for="number" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('numbers.form.label') }}</label>
                <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                    <input id="number" name="number" type="tel" inputmode="tel" autocomplete="off" value="{{ old('number') }}"
                           @error('number') aria-invalid="true" aria-describedby="number-error" @enderror
                           placeholder="{{ __('numbers.form.placeholder') }}"
                           class="h-12 w-full rounded-xl border border-navy-200 bg-white px-4 text-base font-medium text-navy-900 placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <button type="submit" class="inline-flex h-12 items-center justify-center rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                        {{ __('numbers.form.submit') }}
                    </button>
                </div>
                <x-field-error for="number" />
            </form>

            <div class="mt-8 rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-900 dark:border-amber-700/40 dark:bg-amber-900/20 dark:text-amber-100">
                {{ __('numbers.disclaimer') }}
            </div>
        </div>
    </section>
</x-layouts.app>

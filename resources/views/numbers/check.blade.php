<x-layouts.app :title="__('numbers.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">
                {{ __('numbers.eyebrow') }}
            </span>

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('numbers.title') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ __('numbers.subtitle') }}</p>

            <form method="POST" action="{{ route('numbers.lookup') }}" class="mt-6">
                @csrf
                <x-error-summary />
                <label for="number" class="fs-label">{{ __('numbers.form.label') }}</label>
                <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                    <input id="number" name="number" type="tel" inputmode="tel" autocomplete="off" value="{{ old('number') }}"
                           @error('number') aria-invalid="true" aria-describedby="number-error" @enderror
                           placeholder="{{ __('numbers.form.placeholder') }}"
                           class="h-12 w-full rounded-xl border border-white/10 bg-white/[0.04] px-4 text-base font-medium text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <button type="submit" class="inline-flex h-12 items-center justify-center rounded-xl bg-teal-500 px-6 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                        {{ __('numbers.form.submit') }}
                    </button>
                </div>
                <x-field-error for="number" />
            </form>

            <div class="mt-8 rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-900 dark:text-amber-100">
                {{ __('numbers.disclaimer') }}
            </div>
        </div>
    </section>
</x-layouts.app>

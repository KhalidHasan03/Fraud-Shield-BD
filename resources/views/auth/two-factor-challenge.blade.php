<x-layouts.app :title="__('auth.two_factor_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.two_factor_title')" :subtitle="__('auth.two_factor_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('two-factor.challenge.store') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="code" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.two_factor_code') }}</label>
                    <input id="code" name="code" type="text" required autofocus autocomplete="one-time-code" inputmode="numeric"
                           placeholder="{{ __('auth.two_factor_code_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm tracking-[0.2em] text-navy-900 placeholder:tracking-normal placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="code" />
                </div>

                <div class="rounded-xl border border-navy-100 bg-navy-50 p-4 dark:border-navy-800 dark:bg-navy-950/50">
                    <label class="flex items-start gap-2 text-sm text-navy-700 dark:text-navy-200">
                        <input type="checkbox" name="recovery" value="1" @checked(old('recovery')) class="mt-0.5 h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                        <span>
                            <span class="font-semibold">{{ __('auth.two_factor_use_recovery') }}</span>
                            <span class="mt-1 block text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('auth.two_factor_recovery_help') }}</span>
                        </span>
                    </label>
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.two_factor_verify') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 text-center">
                @csrf
                <button type="submit" class="text-sm font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

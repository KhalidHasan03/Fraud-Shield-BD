<x-layouts.app :title="__('auth.two_factor_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.two_factor_title')" :subtitle="__('auth.two_factor_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('two-factor.challenge.store') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="code" class="fs-label">{{ __('auth.two_factor_code') }}</label>
                    <input id="code" name="code" type="text" required autofocus autocomplete="one-time-code" inputmode="numeric"
                           placeholder="{{ __('auth.two_factor_code_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm tracking-[0.2em] text-slate-900 dark:text-white placeholder:tracking-normal placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="code" />
                </div>

                <div class="rounded-xl border border-white/10 bg-white/[0.04] p-4">
                    <label class="flex items-start gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="recovery" value="1" @checked(old('recovery')) class="mt-0.5 h-4 w-4 rounded border-white/20 bg-white/[0.04] text-teal-400 focus:ring-teal-400/30">
                        <span>
                            <span class="font-semibold">{{ __('auth.two_factor_use_recovery') }}</span>
                            <span class="mt-1 block text-xs leading-relaxed text-slate-400">{{ __('auth.two_factor_recovery_help') }}</span>
                        </span>
                    </label>
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                    {{ __('auth.two_factor_verify') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 text-center">
                @csrf
                <button type="submit" class="text-sm font-semibold text-teal-300 hover:text-teal-200">
                    {{ __('auth.logout') }}
                </button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

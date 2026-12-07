<x-layouts.app :title="__('auth.reset_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.reset_title')" :subtitle="__('auth.reset_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="email" class="fs-label">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="{{ __('auth.email_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="email" />
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                    {{ __('auth.send_reset') }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                <a href="{{ route('login') }}" class="font-semibold text-teal-300 hover:text-teal-200">{{ __('auth.login') }}</a>
            </p>
        </x-auth-card>
    </div>
</x-layouts.app>

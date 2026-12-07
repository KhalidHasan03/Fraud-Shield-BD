<x-layouts.app :title="__('auth.login')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.login_title')" :subtitle="__('auth.login_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="email" class="fs-label">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="{{ __('auth.email_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="email" />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="fs-label">{{ __('auth.password') }}</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-teal-300 hover:text-teal-200">{{ __('auth.forgot') }}</a>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           placeholder="{{ __('auth.password_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="password" />
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-400">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-white/20 bg-white/[0.04] text-teal-400 focus:ring-teal-400/30">
                    {{ __('auth.remember') }}
                </label>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                    {{ __('auth.login') }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="font-semibold text-teal-300 hover:text-teal-200">{{ __('auth.register') }}</a>
            </p>
        </x-auth-card>
    </div>
</x-layouts.app>

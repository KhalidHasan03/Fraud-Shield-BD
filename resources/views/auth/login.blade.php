<x-layouts.app :title="__('auth.login')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.login_title')" :subtitle="__('auth.login_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="{{ __('auth.email_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="email" />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="password" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.password') }}</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">{{ __('auth.forgot') }}</a>
                    </div>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           placeholder="{{ __('auth.password_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="password" />
                </div>

                <label class="flex items-center gap-2 text-sm text-navy-600 dark:text-navy-300">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                    {{ __('auth.remember') }}
                </label>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.login') }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-navy-500 dark:text-navy-300">
                {{ __('auth.no_account') }}
                <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">{{ __('auth.register') }}</a>
            </p>
        </x-auth-card>
    </div>
</x-layouts.app>

<x-layouts.app :title="__('auth.reset_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.reset_title')" :subtitle="__('auth.reset_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="{{ __('auth.email_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="email" />
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.send_reset') }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-navy-500 dark:text-navy-300">
                <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">{{ __('auth.login') }}</a>
            </p>
        </x-auth-card>
    </div>
</x-layouts.app>

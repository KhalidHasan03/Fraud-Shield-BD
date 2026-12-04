<x-layouts.app :title="__('auth.new_password_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.new_password_title')" :subtitle="__('auth.new_password_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <x-error-summary />

                <div>
                    <label for="email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="email" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.new_password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="password" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.confirm_password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <x-field-error for="password_confirmation" />
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.update_password') }}
                </button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

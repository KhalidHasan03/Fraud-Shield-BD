<x-layouts.app :title="__('auth.verify_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.verify_title')" :subtitle="__('auth.verify_subtitle')">
            <x-session-status />

            <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900 dark:border-sky-800/60 dark:bg-sky-900/30 dark:text-sky-100">
                {{ __('auth.email') }}: <strong>{{ auth()->user()?->email }}</strong>
            </div>

            <form method="POST" action="{{ route('verification.send') }}" class="mt-5">
                @csrf
                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.resend') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
                @csrf
                <button type="submit" class="text-sm font-semibold text-navy-500 hover:text-navy-800 dark:text-navy-300 dark:hover:text-white">{{ __('auth.logout') }}</button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

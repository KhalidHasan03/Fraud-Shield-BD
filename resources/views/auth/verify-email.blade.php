<x-layouts.app :title="__('auth.verify_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.verify_title')" :subtitle="__('auth.verify_subtitle')">
            <x-session-status />

            <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900 dark:text-sky-100">
                {{ __('auth.email') }}: <strong>{{ auth()->user()?->email }}</strong>
            </div>

            @if (! empty($devVerificationUrl))
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:text-amber-100">
                    <p class="font-semibold">{{ __('auth.verify_dev_title') }}</p>
                    <p class="mt-1 text-xs leading-relaxed">{{ __('auth.verify_dev_body') }}</p>
                    <a href="{{ $devVerificationUrl }}" class="mt-3 inline-flex h-10 items-center justify-center rounded-lg bg-amber-600 px-4 text-sm font-semibold text-white hover:bg-amber-700">
                        {{ __('auth.verify_dev_action') }}
                    </a>
                    <p class="mt-2 break-all text-[11px] text-amber-800/90">{{ $devVerificationUrl }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="mt-5">
                @csrf
                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                    {{ __('auth.resend') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
                @csrf
                <button type="submit" class="text-sm font-semibold text-slate-400 hover:text-slate-100">{{ __('auth.logout') }}</button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

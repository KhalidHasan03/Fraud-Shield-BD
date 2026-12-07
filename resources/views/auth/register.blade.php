<x-layouts.app :title="__('auth.register')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.register_title')" :subtitle="__('auth.register_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
                <x-error-summary />

                <div>
                    <label for="name" class="fs-label">{{ __('auth.name') }}</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="name" />
                </div>

                <div>
                    <label for="email" class="fs-label">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="{{ __('auth.email_placeholder') }}"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="email" />
                </div>

                <div>
                    <label for="password" class="fs-label">{{ __('auth.password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <p class="mt-1 text-xs text-slate-500">{{ __('auth.new_password_subtitle') }}</p>
                    <x-field-error for="password" />
                </div>

                <div>
                    <label for="password_confirmation" class="fs-label">{{ __('auth.confirm_password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1.5 h-11 w-full rounded-xl border border-white/10 bg-white/[0.04] px-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-500 focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15">
                    <x-field-error for="password_confirmation" />
                </div>

                <button type="submit" class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-teal-500 px-5 text-sm font-semibold text-[#042f2e] shadow-lg shadow-teal-500/20 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                    {{ __('auth.create_account') }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-400">
                {{ __('auth.already_registered') }}
                <a href="{{ route('login') }}" class="font-semibold text-teal-300 hover:text-teal-200">{{ __('auth.login') }}</a>
            </p>
        </x-auth-card>
    </div>
</x-layouts.app>

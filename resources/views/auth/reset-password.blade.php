<x-layouts.app :title="__('auth.new_password_title')">
    <div class="mx-auto w-full max-w-md px-4 py-14 sm:px-6">
        <x-auth-card :title="__('auth.new_password_title')" :subtitle="__('auth.new_password_subtitle')">
            <x-session-status />

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <x-error-summary />

                <div>
                    <label for="email" class="fs-label">{{ __('auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username"
                           class="mt-1.5 fs-input">
                    <x-field-error for="email" />
                </div>

                <div>
                    <label for="password" class="fs-label">{{ __('auth.new_password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1.5 fs-input">
                    <x-field-error for="password" />
                </div>

                <div>
                    <label for="password_confirmation" class="fs-label">{{ __('auth.confirm_password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1.5 fs-input">
                    <x-field-error for="password_confirmation" />
                </div>

                <button type="submit" class="fs-btn-primary w-full">
                    {{ __('auth.update_password') }}
                </button>
            </form>
        </x-auth-card>
    </div>
</x-layouts.app>

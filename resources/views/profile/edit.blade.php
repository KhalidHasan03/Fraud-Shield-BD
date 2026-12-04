<x-layouts.app :title="__('auth.profile_title')">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <x-session-status />

        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-teal-700 dark:text-teal-300">{{ __('ui.brand') }}</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl dark:text-white">{{ __('auth.profile_title') }}</h1>
            <p class="mt-2 text-sm text-navy-500 dark:text-navy-300">{{ __('auth.profile_subtitle') }}</p>
        </div>

        @unless ($user->hasVerifiedEmail())
            <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between dark:border-amber-800/60 dark:bg-amber-900/25 dark:text-amber-100">
                <p>{{ __('auth.unverified_notice') }}</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold underline underline-offset-4">{{ __('auth.resend') }}</button>
                </form>
            </div>
        @endunless

        <div class="mt-6 rounded-3xl border border-navy-100 bg-white p-6 shadow-sm sm:p-8 dark:border-navy-800 dark:bg-navy-900">
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')
                <x-error-summary />

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.name_label') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                               class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                        <x-field-error for="name" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                               class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                        <x-field-error for="email" />
                    </div>

                    <div>
                        <label for="locale" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.locale') }}</label>
                        <select id="locale" name="locale" class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                            <option value="bn" @selected(old('locale', $user->locale) === 'bn')>{{ config('localization.locales.bn') }}</option>
                            <option value="en" @selected(old('locale', $user->locale) === 'en')>{{ config('localization.locales.en') }}</option>
                        </select>
                        <x-field-error for="locale" />
                    </div>

                    <div>
                        <label for="timezone" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.timezone') }}</label>
                        <select id="timezone" name="timezone" class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                            @foreach (['Asia/Dhaka', 'Asia/Kolkata', 'Asia/Dubai', 'Asia/Singapore', 'UTC'] as $timezone)
                                <option value="{{ $timezone }}" @selected(old('timezone', $user->timezone) === $timezone)>{{ $timezone }}</option>
                            @endforeach
                        </select>
                        <x-field-error for="timezone" />
                    </div>
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.preferences') }}</legend>
                    <div class="mt-3 space-y-3">
                        <label class="flex items-start gap-3 text-sm text-navy-600 dark:text-navy-300">
                            <input type="checkbox" name="email_updates" value="1" @checked(old('email_updates', data_get($user->notification_preferences, 'email_updates', true))) class="mt-0.5 h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                            {{ __('auth.email_updates') }}
                        </label>
                        <label class="flex items-start gap-3 text-sm text-navy-600 dark:text-navy-300">
                            <input type="checkbox" name="product_updates" value="1" @checked(old('product_updates', data_get($user->notification_preferences, 'product_updates', false))) class="mt-0.5 h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                            {{ __('auth.product_updates') }}
                        </label>
                    </div>

                    <div class="mt-5 grid gap-4 rounded-xl border border-navy-100 p-4 sm:grid-cols-2 dark:border-navy-800">
                        <div>
                            <p class="text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.report_updates') }}</p>
                            <label class="mt-2 flex items-center gap-2 text-sm text-navy-600 dark:text-navy-300">
                                <input type="checkbox" name="notify_report_updates_in_app" value="1" @checked(old('notify_report_updates_in_app', $preferences['report_updates']['in_app'] ?? true)) class="h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                                {{ __('auth.in_app') }}
                            </label>
                            <label class="mt-2 flex items-center gap-2 text-sm text-navy-600 dark:text-navy-300">
                                <input type="checkbox" name="notify_report_updates_mail" value="1" @checked(old('notify_report_updates_mail', $preferences['report_updates']['mail'] ?? true)) class="h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                                {{ __('auth.email') }}
                            </label>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.case_updates') }}</p>
                            <label class="mt-2 flex items-center gap-2 text-sm text-navy-600 dark:text-navy-300">
                                <input type="checkbox" name="notify_case_updates_in_app" value="1" @checked(old('notify_case_updates_in_app', $preferences['case_updates']['in_app'] ?? true)) class="h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                                {{ __('auth.in_app') }}
                            </label>
                            <label class="mt-2 flex items-center gap-2 text-sm text-navy-600 dark:text-navy-300">
                                <input type="checkbox" name="notify_case_updates_mail" value="1" @checked(old('notify_case_updates_mail', $preferences['case_updates']['mail'] ?? true)) class="h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                                {{ __('auth.email') }}
                            </label>
                        </div>
                        <p class="text-xs leading-relaxed text-navy-500 sm:col-span-2 dark:text-navy-300">
                            {{ __('auth.security_notice_help') }}
                        </p>
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('auth.privacy') }}</legend>
                    <label class="mt-3 flex items-start gap-3 text-sm text-navy-600 dark:text-navy-300">
                        <input type="checkbox" name="show_name_publicly" value="1" @checked(old('show_name_publicly', data_get($user->privacy_settings, 'show_name_publicly', false))) class="mt-0.5 h-4 w-4 rounded border-navy-300 text-teal-600 focus:ring-teal-500">
                        {{ __('auth.show_name_publicly') }}
                    </label>
                </fieldset>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('auth.save') }}
                </button>
            </form>
        </div>

        <div class="mt-6 rounded-3xl border border-navy-100 bg-white p-6 shadow-sm sm:p-8 dark:border-navy-800 dark:bg-navy-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-navy-900 dark:text-white">{{ __('privacy.title') }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-navy-500 dark:text-navy-300">{{ __('privacy.subtitle') }}</p>
                </div>
                <a href="{{ route('privacy.export') }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-teal-200 bg-teal-50 px-4 text-sm font-semibold text-teal-800 transition hover:bg-teal-100 dark:border-teal-800 dark:bg-teal-950/40 dark:text-teal-200">
                    {{ __('privacy.export') }}
                </a>
            </div>
            <p class="mt-2 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('privacy.export_help') }}</p>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-navy-100 p-5 dark:border-navy-800">
                    <h3 class="text-sm font-bold text-navy-900 dark:text-white">{{ __('privacy.request_title') }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('privacy.request_help', ['days' => config('security.privacy.request_sla_days')]) }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-rose-700 dark:text-rose-300">{{ __('privacy.deletion_warning') }}</p>

                    <form method="POST" action="{{ route('privacy.requests.store') }}" class="mt-4 space-y-4">
                        @csrf
                        <x-error-summary :fields="['type' => 'privacy_type', 'details' => 'privacy_details', 'password' => 'privacy_password']" />

                        <div>
                            <label for="privacy_type" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('privacy.type') }}</label>
                            <select id="privacy_type" name="type" required class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                                <option value="correction" @selected(old('type') === 'correction')>{{ __('privacy.types.correction') }}</option>
                                <option value="deletion" @selected(old('type') === 'deletion')>{{ __('privacy.types.deletion') }}</option>
                            </select>
                            <x-field-error for="type" />
                        </div>

                        <div>
                            <label for="privacy_details" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('privacy.details') }}</label>
                            <textarea id="privacy_details" name="details" rows="4" required class="mt-1.5 w-full rounded-xl border border-navy-200 bg-white px-3.5 py-3 text-sm text-navy-900 placeholder:text-navy-400 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white" placeholder="{{ __('privacy.details_placeholder') }}">{{ old('details') }}</textarea>
                            <x-field-error for="details" />
                        </div>

                        <div>
                            <label for="privacy_password" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('privacy.password') }}</label>
                            <input id="privacy_password" name="password" type="password" autocomplete="current-password"
                                   @error('password') aria-invalid="true" aria-describedby="privacy_password-error" @enderror
                                   class="mt-1.5 h-11 w-full rounded-xl border border-navy-200 bg-white px-3.5 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                            <p class="mt-1 text-xs text-navy-500 dark:text-navy-300">{{ __('privacy.password_help') }}</p>
                            <x-field-error for="password" id="privacy_password-error" />
                        </div>

                        <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                            {{ __('privacy.submit') }}
                        </button>
                    </form>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-navy-900 dark:text-white">{{ __('privacy.history') }}</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($privacyRequests as $privacyRequest)
                            <div class="rounded-2xl border border-navy-100 p-4 text-sm dark:border-navy-800">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-semibold text-navy-900 dark:text-white">{{ __('privacy.types.'.$privacyRequest->type) }}</p>
                                    <span class="rounded-full bg-navy-50 px-2.5 py-1 text-xs font-semibold text-navy-700 dark:bg-navy-950 dark:text-navy-200">{{ __('privacy.statuses.'.$privacyRequest->status) }}</span>
                                </div>
                                <p class="mt-2 text-xs text-navy-500 dark:text-navy-300">{{ __('privacy.submitted') }}: {{ $privacyRequest->created_at?->format('Y-m-d H:i') }}</p>
                                @if ($privacyRequest->due_at)
                                    <p class="text-xs text-navy-500 dark:text-navy-300">{{ __('privacy.due') }}: {{ $privacyRequest->due_at->format('Y-m-d') }}</p>
                                @endif
                                @if ($privacyRequest->response_notes)
                                    <p class="mt-2 rounded-lg bg-navy-50 p-2 text-xs leading-relaxed text-navy-600 dark:bg-navy-950 dark:text-navy-300">{{ $privacyRequest->response_notes }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-2xl border border-dashed border-navy-200 p-4 text-sm text-navy-500 dark:border-navy-800 dark:text-navy-300">{{ __('privacy.history_empty') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 rounded-3xl border border-rose-200 bg-rose-50/60 p-6 sm:p-8 dark:border-rose-900/60 dark:bg-rose-950/25">
            <h2 class="text-base font-bold text-rose-900 dark:text-rose-100">{{ __('auth.deactivate') }}</h2>
            <p class="mt-2 text-sm leading-relaxed text-rose-800/80 dark:text-rose-200/80">{{ __('auth.deactivate_help') }}</p>

            <details class="mt-4">
                <summary class="cursor-pointer text-sm font-semibold text-rose-800 dark:text-rose-200">{{ __('auth.deactivate_confirm') }}</summary>
                <form method="POST" action="{{ route('account.deactivate') }}" class="mt-4 max-w-sm space-y-3">
                    @csrf
                    <x-error-summary :fields="['password' => 'deactivate_password']" />
                    <div>
                        <label for="deactivate_password" class="block text-sm font-semibold text-rose-900 dark:text-rose-100">{{ __('auth.password') }}</label>
                        <input id="deactivate_password" name="password" type="password" required autocomplete="current-password"
                               @error('password') aria-invalid="true" aria-describedby="deactivate_password-error" @enderror
                               class="mt-1.5 h-11 w-full rounded-xl border border-rose-300 bg-white px-3.5 text-sm text-navy-900 focus:border-rose-500 focus:outline-none focus:ring-4 focus:ring-rose-500/15 dark:border-rose-800 dark:bg-navy-950 dark:text-white">
                        <x-field-error for="password" id="deactivate_password-error" />
                    </div>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-rose-600 px-5 text-sm font-semibold text-white transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-500/25">
                        {{ __('auth.deactivate_button') }}
                    </button>
                </form>
            </details>
        </div>
    </div>
</x-layouts.app>

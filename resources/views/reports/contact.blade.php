<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <h1 class="text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('report.step2_title') }}</h1>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 2])
            </div>

            <form method="POST" action="{{ route('reports.contact.store') }}" class="mt-8 space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="contact_name" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.contact_name') }}</label>
                    <input id="contact_name" name="contact_name" type="text" required maxlength="180"
                           value="{{ old('contact_name', $data['contact_name'] ?? $user?->name ?? '') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @error('contact_name')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.contact_email') }}</label>
                    <input id="contact_email" name="contact_email" type="email" required maxlength="180"
                           value="{{ old('contact_email', $data['contact_email'] ?? $user?->email ?? '') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @if ($user === null)
                        <p class="mt-1 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('report.contact_email_hint') }}</p>
                    @endif
                    @error('contact_email')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.contact_phone') }}</label>
                    <input id="contact_phone" name="contact_phone" type="tel" inputmode="tel" maxlength="32"
                           value="{{ old('contact_phone', $data['contact_phone'] ?? '') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @error('contact_phone')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('reports.create') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-navy-200 px-5 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-950">{{ __('report.back') }}</a>
                    <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">{{ __('report.next') }}</button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>

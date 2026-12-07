<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <span class="fs-eyebrow">{{ __('report.eyebrow') }}</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('report.step2_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('report.contact_email_hint') }}</p>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 2])
            </div>

            <form method="POST" action="{{ route('reports.contact.store') }}" class="mt-8 space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="contact_name" class="fs-label">{{ __('report.contact_name') }}</label>
                    <input id="contact_name" name="contact_name" type="text" required maxlength="180"
                           value="{{ old('contact_name', $data['contact_name'] ?? $user?->name ?? '') }}"
                           class="mt-2 fs-input">
                    <x-field-error for="contact_name" />
                </div>

                <div>
                    <label for="contact_email" class="fs-label">{{ __('report.contact_email') }}</label>
                    <input id="contact_email" name="contact_email" type="email" required maxlength="180"
                           value="{{ old('contact_email', $data['contact_email'] ?? $user?->email ?? '') }}"
                           class="mt-2 fs-input">

                    <x-field-error for="contact_email" />
                </div>

                <div>
                    <label for="contact_phone" class="fs-label">{{ __('report.contact_phone') }}</label>
                    <input id="contact_phone" name="contact_phone" type="tel" inputmode="tel" maxlength="32"
                           value="{{ old('contact_phone', $data['contact_phone'] ?? '') }}"
                           class="mt-2 fs-input">
                    <x-field-error for="contact_phone" />
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('reports.create') }}" class="fs-btn-secondary">{{ __('report.back') }}</a>
                    <button type="submit" class="fs-btn-primary">{{ __('report.next') }}</button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>

<x-layouts.app :title="__('report.track_title')">
    <section class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <span class="fs-eyebrow">{{ __('report.eyebrow') }}</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('report.track_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ __('report.track_subtitle') }}</p>

            <div class="mt-5">
                <x-session-status />
            </div>

            <form method="POST" action="{{ route('reports.track.send') }}" class="mt-6 space-y-5">
                @csrf
                <x-error-summary />
                <div>
                    <label for="reference" class="fs-label">{{ __('report.track_reference') }}</label>
                    <input id="reference" name="reference" type="text" required maxlength="40" value="{{ old('reference') }}"
                           class="mt-2 fs-input uppercase tracking-wider">
                    <x-field-error for="reference" />
                </div>
                <div>
                    <label for="email" class="fs-label">{{ __('report.track_email') }}</label>
                    <input id="email" name="email" type="email" required maxlength="180" value="{{ old('email') }}"
                           class="mt-2 fs-input">
                    <x-field-error for="email" />
                </div>

                <button type="submit" class="fs-btn-primary w-full">{{ __('report.track_send') }}</button>
            </form>

            <p class="mt-4 text-xs leading-relaxed text-slate-400">{{ __('report.track_note') }}</p>
        </div>
    </section>
</x-layouts.app>

<x-layouts.app :title="$report->reference">
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6"><x-session-status /></div>

        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-300">{{ __('report.reference') }}</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $report->reference }}</h1>
                    <p class="mt-2 text-sm text-slate-400">{{ __('report.submitted_at') }}: {{ $report->submitted_at?->format('d M Y, H:i') ?? '—' }}</p>
                </div>
                <span @class([
                    'inline-flex rounded-full border px-3 py-1 text-xs font-semibold',
                    'border-amber-400/25 bg-amber-500/10 text-amber-200' => $report->status === \App\Modules\Reporting\Models\Report::STATUS_AWAITING_CONTACT,
                    'border-emerald-400/25 bg-emerald-500/10 text-emerald-200' => $report->status === \App\Modules\Reporting\Models\Report::STATUS_VERIFIED,
                    'border-rose-400/25 bg-rose-500/10 text-rose-200' => $report->status === \App\Modules\Reporting\Models\Report::STATUS_REJECTED,
                    'border-teal-400/25 bg-teal-500/10 text-teal-200' => ! in_array($report->status, [\App\Modules\Reporting\Models\Report::STATUS_AWAITING_CONTACT,\App\Modules\Reporting\Models\Report::STATUS_VERIFIED,\App\Modules\Reporting\Models\Report::STATUS_REJECTED], true),
                ])>
                    {{ __('report.statuses.'.$report->status) }}
                </span>
            </div>

            @if ($report->status === \App\Modules\Reporting\Models\Report::STATUS_AWAITING_CONTACT)
                <p class="mt-5 rounded-xl border border-amber-400/25 bg-amber-500/10 px-4 py-3 text-sm leading-relaxed text-amber-200">
                    {{ __('report.awaiting_verification') }}
                </p>
            @endif

            <p class="mt-4 text-xs leading-relaxed text-slate-400 dark:text-slate-400">{{ __('report.reference_help') }}</p>

            <dl class="mt-8 grid gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ __('report.review_incident') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ __('report.types.'.$report->incident_type) }}</dd>
                    <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $report->title }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ __('report.review_number') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ $report->maskedNumber() ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ __('report.description') }}</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $report->description }}</dd>
                </div>
                @if ($report->occurred_at !== null)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ __('report.occurred_at') }}</dt>
                        <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $report->occurred_at->format('d M Y') }}</dd>
                    </div>
                @endif
                @if ($report->amount !== null)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ __('report.amount') }}</dt>
                        <dd class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ number_format((float) $report->amount, 2) }} BDT</dd>
                    </div>
                @endif
            </dl>

            <p class="mt-8 rounded-xl border border-white/10 bg-white/[0.04]/60 px-4 py-3 text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                {{ __('report.public_disclaimer') }}
            </p>
        </div>

        <div @class(['mt-8 grid gap-6', 'lg:grid-cols-2' => $canViewEvidence])>
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-black/10">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('report.messages') }}</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($messages as $message)
                        <div @class([
                            'rounded-2xl border px-4 py-3',
                            'border-teal-500/25 bg-teal-500/10 dark:border-teal-400/20 dark:bg-teal-500/10' => $message->sender_type === 'moderator',
                            'border-slate-200 bg-white/80 dark:border-white/10 dark:bg-white/[0.04]' => $message->sender_type !== 'moderator',
                        ])>
                            <p class="text-[11px] font-semibold uppercase tracking-widest text-slate-500">
                                {{ $message->sender_type === 'moderator' ? 'FraudShield BD' : __('report.contact_name') }}
                            </p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $message->body }}</p>
                            <p class="mt-2 text-[11px] text-slate-500">{{ $message->created_at?->format('d M Y, H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">{{ __('report.no_messages') }}</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('reports.messages.store', $report) }}" class="mt-5 space-y-3">
                    @csrf
                    <x-error-summary />
                    <label for="body" class="sr-only">{{ __('report.send_message') }}</label>
                    <textarea id="body" name="body" rows="3" required maxlength="2000" placeholder="{{ __('report.message_placeholder') }}"
                              class="w-full rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2 text-sm text-slate-900 dark:text-white focus:border-teal-400/50 focus:outline-none focus:ring-4 focus:ring-teal-400/15"></textarea>
                    <x-field-error for="body" />
                    <button type="submit" class="fs-btn-primary">{{ __('report.send_message') }}</button>
                </form>
            </div>

            @if ($canViewEvidence)
            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-black/10">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('report.evidence') }}</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ __('report.evidence_hint') }}</p>

                <ul class="mt-4 space-y-2">
                    @forelse ($report->evidence as $file)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-white/10 px-3 py-2 text-sm">
                            <span class="min-w-0 flex-1 truncate text-slate-700 dark:text-slate-300">{{ $file->original_name }}</span>
                            @if ($file->isDownloadable())
                                <a href="{{ $file->signedDownloadUrl() }}" class="font-semibold text-teal-300 underline-offset-4 hover:underline">{{ __('report.download') }}</a>
                            @else
                                <span class="text-xs text-slate-500">{{ ucfirst($file->status) }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-slate-400">{{ __('report.no_evidence') }}</li>
                    @endforelse
                </ul>

                @if ($canUpload)
                    <form method="POST" action="{{ route('reports.evidence.store', $report) }}" enctype="multipart/form-data" class="mt-5 space-y-3">
                        @csrf
                        <x-error-summary :fields="['file' => 'evidence-file']" />
                        <label for="evidence-file" class="sr-only">{{ __('report.upload_evidence') }}</label>
                        <input id="evidence-file" type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                               @error('file') aria-invalid="true" aria-describedby="file-error" @enderror
                               class="block w-full text-sm text-slate-700 dark:text-slate-300 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-slate-100">
                        <x-field-error for="file" />
                        <button type="submit" class="fs-btn-primary">{{ __('report.upload_evidence') }}</button>
                    </form>
                @endif
            </div>
            @endif
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('reports.create') }}" class="fs-btn-secondary">{{ __('report.new_report') }}</a>
            <a href="{{ route('reports.track') }}" class="fs-btn-secondary">{{ __('report.track_cta') }}</a>
        </div>
    </section>
</x-layouts.app>

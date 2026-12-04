<x-layouts.app :title="$report->reference">
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800/60 dark:bg-teal-900/30 dark:text-teal-100">
                {{ session('status') }}
            </div>
        @endif

        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-700 dark:text-teal-300">{{ __('report.reference') }}</p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ $report->reference }}</h1>
                    <p class="mt-2 text-sm text-navy-500 dark:text-navy-300">{{ __('report.submitted_at') }}: {{ $report->submitted_at?->format('d M Y, H:i') ?? '—' }}</p>
                </div>
                <span class="inline-flex rounded-full border border-navy-200 bg-navy-50 px-3 py-1 text-xs font-semibold text-navy-700 dark:border-navy-700 dark:bg-navy-950 dark:text-navy-100">
                    {{ __('report.statuses.'.$report->status) }}
                </span>
            </div>

            @if ($report->status === \App\Modules\Reporting\Models\Report::STATUS_AWAITING_CONTACT)
                <p class="mt-5 rounded-xl border border-amber-200/70 bg-amber-50/70 px-4 py-3 text-sm leading-relaxed text-amber-900 dark:border-amber-700/40 dark:bg-amber-900/20 dark:text-amber-100">
                    {{ __('report.awaiting_verification') }}
                </p>
            @endif

            <p class="mt-4 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('report.reference_help') }}</p>

            <dl class="mt-8 grid gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_incident') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-navy-900 dark:text-white">{{ __('report.types.'.$report->incident_type) }}</dd>
                    <dd class="mt-1 text-sm text-navy-600 dark:text-navy-200">{{ $report->title }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.review_number') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-navy-900 dark:text-white">{{ $report->maskedNumber() ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.description') }}</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ $report->description }}</dd>
                </div>
                @if ($report->occurred_at !== null)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.occurred_at') }}</dt>
                        <dd class="mt-1 text-sm text-navy-700 dark:text-navy-200">{{ $report->occurred_at->format('d M Y') }}</dd>
                    </div>
                @endif
                @if ($report->amount !== null)
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('report.amount') }}</dt>
                        <dd class="mt-1 text-sm text-navy-700 dark:text-navy-200">{{ number_format((float) $report->amount, 2) }} BDT</dd>
                    </div>
                @endif
            </dl>

            <p class="mt-8 rounded-xl border border-navy-100 bg-navy-50/60 px-4 py-3 text-xs leading-relaxed text-navy-600 dark:border-navy-800 dark:bg-navy-950 dark:text-navy-300">
                {{ __('report.public_disclaimer') }}
            </p>
        </div>

        <div @class(['mt-8 grid gap-6', 'lg:grid-cols-2' => $canViewEvidence])>
            <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-sm dark:border-navy-800 dark:bg-navy-900">
                <h2 class="text-lg font-bold text-navy-900 dark:text-white">{{ __('report.messages') }}</h2>

                <div class="mt-4 space-y-3">
                    @forelse ($messages as $message)
                        <div @class([
                            'rounded-2xl border px-4 py-3',
                            'border-teal-200 bg-teal-50/70 dark:border-teal-800/60 dark:bg-teal-900/20' => $message->sender_type === 'moderator',
                            'border-navy-100 bg-navy-50/70 dark:border-navy-800 dark:bg-navy-950' => $message->sender_type !== 'moderator',
                        ])>
                            <p class="text-[11px] font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">
                                {{ $message->sender_type === 'moderator' ? 'FraudShield BD' : __('report.contact_name') }}
                            </p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-navy-700 dark:text-navy-100">{{ $message->body }}</p>
                            <p class="mt-2 text-[11px] text-navy-400 dark:text-navy-400">{{ $message->created_at?->format('d M Y, H:i') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-navy-500 dark:text-navy-300">{{ __('report.no_messages') }}</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('reports.messages.store', $report) }}" class="mt-5 space-y-3">
                    @csrf
                    <x-error-summary />
                    <label for="body" class="sr-only">{{ __('report.send_message') }}</label>
                    <textarea id="body" name="body" rows="3" required maxlength="2000" placeholder="{{ __('report.message_placeholder') }}"
                              class="w-full rounded-xl border border-navy-200 bg-white px-3 py-2 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white"></textarea>
                    <x-field-error for="body" />
                    <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">{{ __('report.send_message') }}</button>
                </form>
            </div>

            @if ($canViewEvidence)
            <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-sm dark:border-navy-800 dark:bg-navy-900">
                <h2 class="text-lg font-bold text-navy-900 dark:text-white">{{ __('report.evidence') }}</h2>
                <p class="mt-1 text-xs leading-relaxed text-navy-500 dark:text-navy-300">{{ __('report.evidence_hint') }}</p>

                <ul class="mt-4 space-y-2">
                    @forelse ($report->evidence as $file)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-navy-100 px-3 py-2 text-sm dark:border-navy-800">
                            <span class="min-w-0 flex-1 truncate text-navy-700 dark:text-navy-100">{{ $file->original_name }}</span>
                            @if ($file->isDownloadable())
                                <a href="{{ $file->signedDownloadUrl() }}" class="font-semibold text-teal-700 underline-offset-4 hover:underline dark:text-teal-300">{{ __('report.download') }}</a>
                            @else
                                <span class="text-xs text-navy-400 dark:text-navy-400">{{ ucfirst($file->status) }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-navy-500 dark:text-navy-300">{{ __('report.no_evidence') }}</li>
                    @endforelse
                </ul>

                @if ($canUpload)
                    <form method="POST" action="{{ route('reports.evidence.store', $report) }}" enctype="multipart/form-data" class="mt-5 space-y-3">
                        @csrf
                        <x-error-summary :fields="['file' => 'evidence-file']" />
                        <label for="evidence-file" class="sr-only">{{ __('report.upload_evidence') }}</label>
                        <input id="evidence-file" type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                               @error('file') aria-invalid="true" aria-describedby="file-error" @enderror
                               class="block w-full text-sm text-navy-700 file:mr-3 file:rounded-lg file:border-0 file:bg-navy-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-navy-700 dark:text-navy-200 dark:file:bg-navy-800 dark:file:text-navy-100">
                        <x-field-error for="file" />
                        <button type="submit" class="inline-flex h-10 items-center justify-center rounded-xl bg-teal-600 px-5 text-sm font-semibold text-white transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">{{ __('report.upload_evidence') }}</button>
                    </form>
                @endif
            </div>
            @endif
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('reports.create') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-navy-200 px-5 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-950">{{ __('report.new_report') }}</a>
            <a href="{{ route('reports.track') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-navy-200 px-5 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-950">{{ __('report.track_cta') }}</a>
        </div>
    </section>
</x-layouts.app>

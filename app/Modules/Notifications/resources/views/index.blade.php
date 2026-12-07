<x-layouts.app :title="__('notifications::index.title')">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <x-session-status />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="fs-eyebrow">{{ __('ui.brand') }}</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('notifications::index.title') }}</h1>
                <p class="mt-2 text-sm text-slate-400">{{ __('notifications::index.subtitle') }}</p>
            </div>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="fs-btn-secondary">
                        {{ __('notifications::index.mark_all') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="mt-8 space-y-3">
            @forelse ($notifications as $notification)
                @php($isUnread = $notification->read_at === null)
                <article @class([
                    'rounded-2xl border p-5 backdrop-blur transition',
                    'border-teal-400/25 bg-teal-500/[0.07] shadow-[0_0_0_1px_rgba(45,212,191,0.08)]' => $isUnread,
                    'border-slate-200 bg-white dark:border-white/10 dark:bg-white/[0.04]' => ! $isUnread,
                ])>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex gap-3">
                            <span @class([
                                'mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl ring-1',
                                'bg-teal-500/15 text-teal-300 ring-teal-400/30' => $isUnread,
                                'bg-slate-100 text-slate-500 ring-slate-200 dark:bg-white/[0.05] dark:text-slate-400 dark:ring-white/10' => ! $isUnread,
                            ])>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M12 4a4 4 0 0 0-4 4v2.5c0 .8-.3 1.6-.9 2.2L6 14h12l-1.1-1.3c-.6-.6-.9-1.4-.9-2.2V8a4 4 0 0 0-4-4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 17a3 3 0 0 0 6 0" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">
                                        {{ $notification->data['reference'] ?? __('notifications::index.general') }}
                                    </p>
                                    @if ($isUnread)
                                        <span class="inline-flex items-center rounded-full bg-teal-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-teal-700 dark:text-teal-300 ring-1 ring-teal-400/20">{{ __('notifications::index.unread') ?? 'New' }}</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">
                                    {{ $notification->data['status'] ?? '' }}
                                </p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-400">
                                    {{ $notification->data['message'] ?? __('notifications::index.general_message') }}
                                </p>
                                <p class="mt-2 font-mono text-[11px] text-slate-500">{{ $notification->created_at?->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 sm:pl-12">
                            @if (! empty($notification->data['url']))
                                <a href="{{ $notification->data['url'] }}" class="fs-btn-primary !h-9 !px-3 !text-xs">
                                    {{ __('notifications::index.open') }}
                                </a>
                            @endif
                            @if ($isUnread)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex h-9 items-center rounded-lg border border-white/10 bg-white/[0.03] px-3 text-xs font-semibold text-slate-300 transition hover:bg-white/[0.08] hover:text-white">
                                        {{ __('notifications::index.mark_read') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-10 text-center backdrop-blur">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white/[0.05] text-slate-400 ring-1 ring-white/10">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.5c0 .8-.3 1.6-.9 2.2L6 14h12l-1.1-1.3c-.6-.6-.9-1.4-.9-2.2V8a4 4 0 0 0-4-4Z" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 17a3 3 0 0 0 6 0" stroke-linecap="round"/></svg>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">{{ __('notifications::index.empty_title') }}</p>
                    <p class="mt-1 text-sm text-slate-400">{{ __('notifications::index.empty_text') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</x-layouts.app>

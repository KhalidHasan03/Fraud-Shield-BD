<x-layouts.app :title="__('notifications::index.title')">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <x-session-status />

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-teal-700 dark:text-teal-300">{{ __('ui.brand') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl dark:text-white">{{ __('notifications::index.title') }}</h1>
                <p class="mt-2 text-sm text-navy-500 dark:text-navy-300">{{ __('notifications::index.subtitle') }}</p>
            </div>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-navy-200 px-4 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-900">
                        {{ __('notifications::index.mark_all') }}
                    </button>
                </form>
            @endif
        </div>

        <div class="mt-8 space-y-3">
            @forelse ($notifications as $notification)
                <article @class([
                    'rounded-2xl border p-5',
                    'border-teal-200 bg-teal-50/40 dark:border-teal-800 dark:bg-teal-950/20' => $notification->read_at === null,
                    'border-navy-100 bg-white dark:border-navy-800 dark:bg-navy-900' => $notification->read_at !== null,
                ])>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">
                                {{ $notification->data['reference'] ?? __('notifications::index.general') }}
                            </p>
                            <p class="mt-1 text-sm font-semibold text-navy-900 dark:text-white">
                                {{ $notification->data['status'] ?? '' }}
                            </p>
                            <p class="mt-1 text-sm leading-relaxed text-navy-600 dark:text-navy-300">
                                {{ $notification->data['message'] ?? __('notifications::index.general_message') }}
                            </p>
                            <p class="mt-2 text-xs text-navy-400 dark:text-navy-400">{{ $notification->created_at?->diffForHumans() }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if (! empty($notification->data['url']))
                                <a href="{{ $notification->data['url'] }}" class="inline-flex h-9 items-center rounded-lg bg-teal-600 px-3 text-xs font-semibold text-white transition hover:bg-teal-700">
                                    {{ __('notifications::index.open') }}
                                </a>
                            @endif
                            @if ($notification->read_at === null)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex h-9 items-center rounded-lg border border-navy-200 px-3 text-xs font-semibold text-navy-700 transition hover:bg-navy-50 dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-800">
                                        {{ __('notifications::index.mark_read') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-navy-100 bg-white p-8 text-center dark:border-navy-800 dark:bg-navy-900">
                    <p class="text-sm font-semibold text-navy-900 dark:text-white">{{ __('notifications::index.empty_title') }}</p>
                    <p class="mt-1 text-sm text-navy-500 dark:text-navy-300">{{ __('notifications::index.empty_text') }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </div>
</x-layouts.app>

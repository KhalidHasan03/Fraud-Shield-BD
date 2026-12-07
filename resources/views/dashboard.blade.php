<x-layouts.app :title="__('dashboard.title')">
    @php
        $reports = $metrics['reports'];
        $cases = $metrics['cases'];
        $notifications = $metrics['notifications'];
        $security = $metrics['security'];
        $privacy = $metrics['privacy'];
        $signals = $metrics['signals'];
        $watchNumbers = $metrics['watch_numbers'];
        $generatedAt = $metrics['generated_at'];
    @endphp

    <div class="ops-shell relative min-h-screen overflow-hidden bg-[#0b1220] text-slate-100">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_70%_35%_at_50%_-10%,rgba(45,212,191,0.12),transparent_65%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_40%_30%_at_85%_15%,rgba(56,189,248,0.06),transparent_70%)]"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            <x-session-status class="mb-4" />

            <div class="ops-panel relative overflow-hidden rounded-2xl border border-slate-700/50 bg-[#121c2e]/90 p-6 shadow-xl shadow-black/20">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-teal-500/8 blur-3xl"></div>
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-2 rounded-md border border-teal-500/30 bg-teal-500/10 px-2.5 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.24em] text-teal-300">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-teal-400"></span>
                                {{ __('dashboard.eyebrow') }}
                            </span>
                            <span class="rounded-md border border-slate-700/60 bg-slate-800/60 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-slate-400">{{ __('dashboard.secure_channel') }}</span>
                        </div>
                        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('dashboard.title') }}</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">{{ __('dashboard.subtitle') }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-mono text-slate-500">{{ __('dashboard.last_sync') }}:</span>
                            <span class="font-mono text-slate-300">{{ $generatedAt->format('Y-m-d H:i:s') }}</span>
                            <span class="text-slate-600">|</span>
                            <span class="font-mono text-slate-300">{{ $user->name }}</span>
                            <span class="text-slate-600">|</span>
                            <span class="font-mono text-slate-400">{{ $user->email }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($security['email_verified'])
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>{{ __('dashboard.verified_identity') }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs font-semibold text-amber-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>{{ __('dashboard.unverified_identity') }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 rounded-lg border {{ $security['two_factor'] ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300' : 'border-slate-500/30 bg-slate-500/10 text-slate-300' }} px-3 py-2 text-xs font-semibold">
                            <span class="h-1.5 w-1.5 rounded-full {{ $security['two_factor'] ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
                            {{ $security['two_factor'] ? __('dashboard.two_factor_on') : __('dashboard.two_factor_off') }}
                        </span>
                        <a href="{{ route('reports.create') }}" class="inline-flex h-10 items-center rounded-xl bg-teal-500 px-4 text-sm font-semibold text-[#062a2a] shadow-lg shadow-teal-500/15 transition hover:bg-teal-400 focus:outline-none focus:ring-4 focus:ring-teal-400/20">
                            {{ __('dashboard.action.report') }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-6">
                <x-dashboard.stat-card :label="__('dashboard.reports_total')" :value="$reports['total']" :hint="__('dashboard.reports_total_hint')" tone="teal" :href="route('reports.track')" />
                <x-dashboard.stat-card :label="__('dashboard.reports_open')" :value="$reports['open']" :hint="__('dashboard.reports_open_hint')" tone="amber" :href="route('reports.track')" />
                <x-dashboard.stat-card :label="__('dashboard.reports_verified')" :value="$reports['verified']" :hint="__('dashboard.reports_verified_hint')" tone="blue" />
                <x-dashboard.stat-card :label="__('dashboard.cases_active')" :value="$cases['active']" :hint="__('dashboard.cases_active_hint')" tone="teal" />
                <x-dashboard.stat-card :label="__('dashboard.notifications_unread')" :value="$notifications['unread']" :hint="__('dashboard.notifications_unread_hint')" tone="amber" :href="route('notifications.index')" />
                <x-dashboard.stat-card :label="__('dashboard.watched_numbers')" :value="$signals['watched_numbers']" :hint="__('dashboard.watched_numbers_hint')" tone="slate" :href="route('numbers.check')" />
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-12">
                <div class="xl:col-span-7">
                    <x-dashboard.panel :title="__('dashboard.recent_reports')" :subtitle="__('dashboard.recent_reports_sub')" :action="route('reports.track')" :actionLabel="__('dashboard.action.track')">
                        @if ($reports['recent']->isEmpty())
                            <p class="text-sm text-slate-400">{{ __('dashboard.no_reports') }}</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[560px] text-left text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-700/50 font-mono text-[10px] uppercase tracking-wider text-slate-500">
                                            <th class="pb-3 pr-4 font-medium">{{ __('dashboard.table.reference') }}</th>
                                            <th class="pb-3 pr-4 font-medium">{{ __('dashboard.table.subject') }}</th>
                                            <th class="pb-3 pr-4 font-medium">{{ __('dashboard.table.status') }}</th>
                                            <th class="pb-3 font-medium">{{ __('dashboard.table.time') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-700/40">
                                        @foreach ($reports['recent'] as $report)
                                            <tr class="text-slate-300">
                                                <td class="py-3 pr-4 font-mono text-xs text-teal-300">{{ $report->reference }}</td>
                                                <td class="py-3 pr-4">
                                                    <div class="max-w-[260px] truncate text-sm text-slate-200">{{ $report->title }}</div>
                                                    @if ($report->normalized_number)
                                                        <div class="mt-0.5 font-mono text-[11px] text-slate-500">{{ $report->maskedNumber() }}</div>
                                                    @endif
                                                </td>
                                                <td class="py-3 pr-4"><x-dashboard.status-badge :status="$report->status" /></td>
                                                <td class="py-3 font-mono text-xs text-slate-500">{{ $report->created_at?->diffForHumans() }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </x-dashboard.panel>
                </div>

                <div class="xl:col-span-5">
                    <x-dashboard.panel :title="__('dashboard.security_posture')" :subtitle="__('dashboard.security_posture_sub')" :action="route('profile.edit')" :actionLabel="__('dashboard.action.profile')">
                        <dl class="space-y-4">
                            <div class="flex items-center justify-between gap-4 border-b border-slate-700/40 pb-3">
                                <dt class="text-sm text-slate-400">{{ __('dashboard.security.email') }}</dt>
                                <dd><x-dashboard.status-badge :status="$security['email_verified'] ? 'verified' : 'pending'" :label="$security['email_verified'] ? __('dashboard.status.verified') : __('dashboard.unverified_identity')" /></dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-700/40 pb-3">
                                <dt class="text-sm text-slate-400">{{ __('dashboard.security.two_factor') }}</dt>
                                <dd class="text-sm font-medium {{ $security['two_factor'] ? 'text-emerald-300' : 'text-amber-300' }}">{{ $security['two_factor'] ? __('dashboard.security.enabled') : __('dashboard.security.disabled') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-700/40 pb-3">
                                <dt class="text-sm text-slate-400">{{ __('dashboard.security.account') }}</dt>
                                <dd><x-dashboard.status-badge :status="$security['account_status']" /></dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-b border-slate-700/40 pb-3">
                                <dt class="text-sm text-slate-400">{{ __('dashboard.security.last_login') }}</dt>
                                <dd class="font-mono text-xs text-slate-300">{{ $security['last_login_at']?->format('Y-m-d H:i') ?? __('dashboard.security.never') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-sm text-slate-400">{{ __('dashboard.security.privacy_request') }}</dt>
                                <dd>
                                    @if ($privacy['latest_status'])
                                        <x-dashboard.status-badge :status="$privacy['latest_status']" />
                                    @else
                                        <span class="text-sm text-slate-500">{{ __('dashboard.security.none') }}</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </x-dashboard.panel>
                </div>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-12">
                <div class="xl:col-span-7">
                    <x-dashboard.panel :title="__('dashboard.recent_cases')" :subtitle="__('dashboard.recent_cases_sub')">
                        @if ($cases['recent']->isEmpty())
                            <p class="text-sm text-slate-400">{{ __('dashboard.no_cases') }}</p>
                        @else
                            <div class="space-y-3">
                                @foreach ($cases['recent'] as $case)
                                    <div class="flex flex-col gap-3 rounded-xl border border-slate-700/40 bg-white/[0.02] p-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-mono text-xs text-teal-300">{{ $case->reference }}</span>
                                                <x-dashboard.status-badge :status="$case->status" />
                                                <span class="rounded border border-white/10 px-1.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-slate-400">{{ __('dashboard.priority.'.$case->priority) }}</span>
                                            </div>
                                            <p class="mt-1 truncate text-sm text-slate-200">{{ $case->title }}</p>
                                        </div>
                                        <div class="shrink-0 font-mono text-xs text-slate-500">{{ $case->updated_at?->diffForHumans() }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </x-dashboard.panel>
                </div>

                <div class="xl:col-span-5 space-y-6">
                    <x-dashboard.panel :title="__('dashboard.watchlist')" :subtitle="__('dashboard.watchlist_sub')" :action="route('numbers.check')" :actionLabel="__('dashboard.action.check')">
                        @if ($watchNumbers->isEmpty())
                            <p class="text-sm text-slate-400">{{ __('dashboard.no_watch') }}</p>
                        @else
                            <ul class="space-y-3">
                                @foreach ($watchNumbers as $number)
                                    <li class="flex items-center justify-between gap-3 border-b border-slate-700/40 pb-3 last:border-0 last:pb-0">
                                        <div>
                                            <p class="font-mono text-sm text-slate-200">{{ $number->masked }}</p>
                                            <p class="mt-0.5 text-[11px] text-slate-500">{{ strtoupper((string) $number->type) }} · {{ (int) $number->report_count }} {{ __('dashboard.reports_total') }}</p>
                                        </div>
                                        <x-dashboard.status-badge :status="$number->status" />
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </x-dashboard.panel>

                    <x-dashboard.panel :title="__('dashboard.alerts')" :subtitle="__('dashboard.alerts_sub')" :action="route('notifications.index')" :actionLabel="__('dashboard.action.notifications')">
                        @if ($notifications['recent']->isEmpty())
                            <p class="text-sm text-slate-400">{{ __('dashboard.no_notifications') }}</p>
                        @else
                            <ul class="space-y-3">
                                @foreach ($notifications['recent'] as $notification)
                                    @php $data = is_array($notification->data ?? null) ? $notification->data : []; @endphp
                                    <li class="flex items-start gap-3 border-b border-slate-700/40 pb-3 last:border-0 last:pb-0">
                                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-slate-600' : 'bg-teal-400 shadow-[0_0_8px_rgba(45,212,191,0.9)]' }}"></span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm text-slate-200">{{ $data['message'] ?? ($data['reference'] ?? __('dashboard.alerts')) }}</p>
                                            <div class="mt-1 flex items-center gap-2 font-mono text-[11px] text-slate-500">
                                                <span>{{ $notification->created_at?->diffForHumans() }}</span>
                                                @if (! $notification->read_at)
                                                    <span class="text-teal-300">{{ __('dashboard.feed.new') }}</span>
                                                @endif
                                                @if (! empty($data['url']))
                                                    <a href="{{ $data['url'] }}" class="text-teal-300 hover:text-teal-200">{{ __('dashboard.feed.view') }}</a>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </x-dashboard.panel>
                </div>
            </div>

            <div class="mt-6">
                <x-dashboard.panel :title="__('dashboard.quick_actions')" :subtitle="__('dashboard.quick_actions_sub')">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        <a href="{{ route('reports.create') }}" class="group rounded-xl border border-teal-500/30 bg-teal-500/10 px-4 py-4 text-sm font-semibold text-teal-200 transition hover:bg-teal-500/15">
                            <span class="block font-mono text-[10px] uppercase tracking-wider text-teal-400/80">01</span>
                            <span class="mt-2 block">{{ __('dashboard.action.report') }}</span>
                        </a>
                        <a href="{{ route('numbers.check') }}" class="group rounded-xl border border-slate-700/50 bg-[#121c2e]/70 px-4 py-4 text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-[#172235]">
                            <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-500">02</span>
                            <span class="mt-2 block">{{ __('dashboard.action.check') }}</span>
                        </a>
                        <a href="{{ route('reports.track') }}" class="group rounded-xl border border-slate-700/50 bg-[#121c2e]/70 px-4 py-4 text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-[#172235]">
                            <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-500">03</span>
                            <span class="mt-2 block">{{ __('dashboard.action.track') }}</span>
                        </a>
                        <a href="{{ route('notifications.index') }}" class="group rounded-xl border border-slate-700/50 bg-[#121c2e]/70 px-4 py-4 text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-[#172235]">
                            <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-500">04</span>
                            <span class="mt-2 block">{{ __('dashboard.action.notifications') }}</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="group rounded-xl border border-slate-700/50 bg-[#121c2e]/70 px-4 py-4 text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-[#172235]">
                            <span class="block font-mono text-[10px] uppercase tracking-wider text-slate-500">05</span>
                            <span class="mt-2 block">{{ __('dashboard.action.profile') }}</span>
                        </a>
                    </div>
                </x-dashboard.panel>
            </div>
        </div>
    </div>
</x-layouts.app>

@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('ui.hero.subtitle') }}">

    <title>{{ $title ? $title.' · '.__('ui.brand') : __('ui.brand').' — '.__('ui.hero.title') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|noto-sans-bengali:400,500,600,700" rel="stylesheet" />

    <style>[x-cloak]{display:none !important;}</style>
    <script>
        (function () {
            const stored = localStorage.getItem('theme');
            const dark = stored ? stored === 'dark' : true;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body @class([
    'min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-teal-100 selection:text-teal-900 dark:bg-[#060b14] dark:text-slate-100',
    'font-bangla' => app()->getLocale() === 'bn',
    'font-sans' => app()->getLocale() !== 'bn',
])>
    <div class="pointer-events-none fixed inset-0 -z-10 hidden overflow-hidden dark:block" id="fx-bg">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-10%,rgba(20,184,166,0.18),transparent_60%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_40%_40%_at_80%_20%,rgba(56,189,248,0.08),transparent_60%)]"></div>
        <div class="absolute inset-0 opacity-[0.07]" style="background-image:linear-gradient(rgba(45,212,191,0.9) 1px,transparent 1px),linear-gradient(90deg,rgba(45,212,191,0.9) 1px,transparent 1px);background-size:42px 42px;"></div>
        <div class="absolute inset-0 opacity-[0.03]" style="background-image:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(255,255,255,0.15) 2px,rgba(255,255,255,0.15) 4px);"></div>
    </div>
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden dark:hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_70%_45%_at_50%_-5%,rgba(20,184,166,0.10),transparent_65%)]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(180deg,#f8fbfd_0%,#eef4f8_100%)]"></div>
    </div>
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-teal-500 focus:px-4 focus:py-2 focus:text-white">
        {{ app()->getLocale() === 'bn' ? 'মূল বিষয়বস্তুতে যান' : 'Skip to content' }}
    </a>

    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/92 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-[#0a1220]/75 dark:shadow-[0_1px_0_rgba(45,212,191,0.08)]">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-600 text-white shadow-sm dark:bg-teal-500/15 dark:text-teal-300 dark:ring-1 dark:ring-teal-400/30">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="m8.8 12.2 2.1 2.1 4.3-4.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('ui.brand') }}</span>
                    <span class="text-[11px] font-medium uppercase tracking-widest text-slate-500">{{ __('ui.tagline') }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white">{{ __('ui.nav.home') }}</a>
                <a href="{{ route('numbers.check') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white">{{ __('ui.nav.check') }}</a>
                <a href="{{ route('reports.create') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white">{{ __('ui.nav.report') }}</a>
                <a href="{{ route('content.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white">{{ __('ui.nav.learn') }}</a>
                <a href="{{ route('home').'#help' }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white">{{ __('ui.nav.help') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="hidden items-center rounded-lg border border-slate-200 bg-slate-100/80 p-0.5 sm:flex dark:border-white/10 dark:bg-white/[0.03]" role="group" aria-label="{{ __('ui.language') }}">
                    @foreach (config('localization.locales') as $code => $label)
                        <a href="{{ route('language.switch', $code) }}"
                           @class([
                               'rounded-md px-2.5 py-1 text-xs font-semibold transition',
                               'bg-teal-600 text-white shadow-sm dark:bg-teal-500 dark:text-[#042f2e]' => app()->getLocale() === $code,
                               'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' => app()->getLocale() !== $code,
                           ])
                           hreflang="{{ $code }}">{{ $label }}</a>
                    @endforeach
                </div>

                <button type="button"
                        id="theme-toggle"
                        aria-pressed="true"
                        aria-label="{{ __('ui.theme.toggle') }}"
                        class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-300 dark:hover:bg-white/[0.08] dark:hover:text-white">
                    <svg data-theme-icon="sun" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke-linecap="round"/>
                    </svg>
                    <svg data-theme-icon="moon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                @auth
                    @php($unreadNotificationCount = auth()->user()->unreadNotifications()->count())
                    <a href="{{ route('notifications.index') }}" class="relative grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 hover:text-slate-900 dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-300 dark:hover:bg-white/[0.08] dark:hover:text-white" aria-label="{{ __('notifications::index.title') }}" title="{{ __('notifications::index.title') }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M12 4a4 4 0 0 0-4 4v2.5c0 .8-.3 1.6-.9 2.2L6 14h12l-1.1-1.3c-.6-.6-.9-1.4-.9-2.2V8a4 4 0 0 0-4-4Z" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9 17a3 3 0 0 0 6 0" stroke-linecap="round"/>
                        </svg>
                        @if ($unreadNotificationCount > 0)
                            <span class="absolute -right-1 -top-1 grid min-w-[1.15rem] place-items-center rounded-full bg-rose-500 px-1 py-0.5 text-[10px] font-bold leading-none text-white ring-2 ring-white dark:ring-[#0a1220]">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('dashboard') }}" class="hidden rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 sm:inline-flex dark:border-white/15 dark:bg-white/[0.03] dark:text-slate-200 dark:hover:bg-white/[0.08]">{{ __('ui.nav.dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 dark:bg-teal-500 dark:text-[#042f2e] dark:shadow-lg dark:shadow-teal-500/20 dark:hover:bg-teal-400">{{ __('auth.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:inline-flex dark:bg-teal-500 dark:text-[#042f2e] dark:shadow-lg dark:shadow-teal-500/20 dark:hover:bg-teal-400">{{ __('auth.login') }}</a>
                @endauth

                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-navigation" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 lg:hidden dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-300" aria-label="Menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

        <div id="mobile-navigation-wrap" class="hidden border-t border-slate-200 bg-white/96 px-4 py-3 backdrop-blur-xl lg:hidden dark:border-white/10 dark:bg-[#0a1220]/95">
            <nav id="mobile-navigation" class="flex flex-col gap-1" aria-label="Mobile">
                <a href="{{ route('numbers.check') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5">{{ __('ui.nav.check') }}</a>
                <a href="{{ route('reports.create') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5">{{ __('ui.nav.report') }}</a>
                <a href="{{ route('content.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5">{{ __('ui.nav.learn') }}</a>
                <a href="{{ route('home').'#help' }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-white/5">{{ __('ui.nav.help') }}</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-teal-700 hover:bg-slate-50 dark:text-teal-300 dark:hover:bg-white/5">{{ __('ui.nav.dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-teal-600 px-3 py-2 text-left text-sm font-semibold text-white dark:bg-teal-500 dark:text-[#042f2e]">{{ __('auth.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-teal-600 px-3 py-2 text-sm font-semibold text-white dark:bg-teal-500 dark:text-[#042f2e]">{{ __('auth.login') }}</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-slate-100/80 backdrop-blur dark:border-white/10 dark:bg-[#050a12]/80">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-600 text-white shadow-sm dark:bg-teal-500/15 dark:text-teal-300 dark:ring-1 dark:ring-teal-400/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="text-base font-semibold text-slate-900 dark:text-white">{{ __('ui.brand') }}</span>
                </div>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ __('ui.footer.disclaimer') }}</p>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('ui.nav.learn') }}</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('content.index') }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.modules.check_title') }}</a></li>
                    <li><a href="{{ route('content.index') }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.modules.report_title') }}</a></li>
                    <li><a href="{{ route('reports.track') }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.modules.track_title') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-widest text-slate-500">{{ __('ui.nav.help') }}</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('home').'#help' }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.help.title') }}</a></li>
                    <li><a href="{{ route('reports.create') }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.nav.report') }}</a></li>
                    <li><a href="{{ url('/staff') }}" class="hover:text-teal-700 dark:hover:text-teal-300">{{ __('ui.nav.staff') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-200 py-5 dark:border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} {{ __('ui.brand') }}. {{ __('ui.footer.rights') }}</p>
                <p class="font-mono tracking-wider text-teal-700/80 dark:text-teal-400/70">{{ __('ui.tagline') }}</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

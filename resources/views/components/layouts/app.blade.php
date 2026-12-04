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

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body @class([
    'min-h-screen bg-surface text-navy-900 antialiased dark:bg-navy-950 dark:text-navy-50',
    'font-bangla' => app()->getLocale() === 'bn',
    'font-sans' => app()->getLocale() !== 'bn',
])>
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-teal-600 focus:px-4 focus:py-2 focus:text-white">
        {{ app()->getLocale() === 'bn' ? 'মূল বিষয়বস্তুতে যান' : 'Skip to content' }}
    </a>

    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 border-b border-navy-100/80 bg-white/85 backdrop-blur-lg dark:border-navy-800 dark:bg-navy-950/85">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-navy-900 text-teal-300 dark:bg-teal-600 dark:text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="m8.8 12.2 2.1 2.1 4.3-4.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="text-base font-semibold tracking-tight">{{ __('ui.brand') }}</span>
                    <span class="text-[11px] font-medium uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('ui.tagline') }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Primary">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-navy-50 hover:text-navy-900 dark:text-navy-200 dark:hover:bg-navy-900 dark:hover:text-white">{{ __('ui.nav.home') }}</a>
                <a href="{{ route('numbers.check') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-navy-50 hover:text-navy-900 dark:text-navy-200 dark:hover:bg-navy-900 dark:hover:text-white">{{ __('ui.nav.check') }}</a>
                <a href="{{ route('reports.create') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-navy-50 hover:text-navy-900 dark:text-navy-200 dark:hover:bg-navy-900 dark:hover:text-white">{{ __('ui.nav.report') }}</a>
                <a href="{{ route('content.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-navy-50 hover:text-navy-900 dark:text-navy-200 dark:hover:bg-navy-900 dark:hover:text-white">{{ __('ui.nav.learn') }}</a>
                <a href="{{ route('home').'#help' }}" class="rounded-lg px-3 py-2 text-sm font-medium text-navy-700 transition hover:bg-navy-50 hover:text-navy-900 dark:text-navy-200 dark:hover:bg-navy-900 dark:hover:text-white">{{ __('ui.nav.help') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="hidden items-center rounded-lg border border-navy-100 p-0.5 dark:border-navy-800 sm:flex" role="group" aria-label="{{ __('ui.language') }}">
                    @foreach (config('localization.locales') as $code => $label)
                        <a href="{{ route('language.switch', $code) }}"
                           @class([
                               'rounded-md px-2.5 py-1 text-xs font-semibold transition',
                               'bg-navy-900 text-white dark:bg-teal-600' => app()->getLocale() === $code,
                               'text-navy-500 hover:text-navy-900 dark:text-navy-300 dark:hover:text-white' => app()->getLocale() !== $code,
                           ])
                           hreflang="{{ $code }}">{{ $label }}</a>
                    @endforeach
                </div>

                <button type="button"
                        x-data="{ dark: document.documentElement.classList.contains('dark') }"
                        @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.theme = dark ? 'dark' : 'light';"
                        :aria-pressed="dark"
                        aria-label="{{ __('ui.theme.toggle') }}"
                        class="grid h-9 w-9 place-items-center rounded-lg border border-navy-100 text-navy-600 transition hover:bg-navy-50 dark:border-navy-800 dark:text-navy-300 dark:hover:bg-navy-900">
                    <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" stroke-linecap="round"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                @auth
                    <a href="{{ route('notifications.index') }}" class="hidden rounded-lg border border-navy-200 px-4 py-2 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 sm:inline-flex dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-900">{{ __('notifications::index.title') }}</a>
                    <a href="{{ route('dashboard') }}" class="hidden rounded-lg border border-navy-200 px-4 py-2 text-sm font-semibold text-navy-700 transition hover:bg-navy-50 sm:inline-flex dark:border-navy-700 dark:text-navy-200 dark:hover:bg-navy-900">{{ __('ui.nav.dashboard') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">{{ __('auth.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:inline-flex">{{ __('auth.login') }}</a>
                @endauth

                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-controls="mobile-navigation" class="grid h-9 w-9 place-items-center rounded-lg border border-navy-100 text-navy-600 dark:border-navy-800 dark:text-navy-300 lg:hidden" aria-label="Menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak class="border-t border-navy-100 bg-white px-4 py-3 dark:border-navy-800 dark:bg-navy-950 lg:hidden">
            <nav id="mobile-navigation" class="flex flex-col gap-1" aria-label="Mobile">
                <a href="{{ route('numbers.check') }}" class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-navy-50 dark:hover:bg-navy-900">{{ __('ui.nav.check') }}</a>
                <a href="{{ route('reports.create') }}" class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-navy-50 dark:hover:bg-navy-900">{{ __('ui.nav.report') }}</a>
                <a href="{{ route('content.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-navy-50 dark:hover:bg-navy-900">{{ __('ui.nav.learn') }}</a>
                <a href="{{ route('home').'#help' }}" class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-navy-50 dark:hover:bg-navy-900">{{ __('ui.nav.help') }}</a>
                @auth
                    <a href="{{ route('notifications.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-teal-700 hover:bg-navy-50 dark:text-teal-300 dark:hover:bg-navy-900">{{ __('notifications::index.title') }}</a>
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-teal-700 hover:bg-navy-50 dark:text-teal-300 dark:hover:bg-navy-900">{{ __('ui.nav.dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-teal-600 px-3 py-2 text-sm font-semibold text-white">{{ __('auth.login') }}</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="border-t border-navy-100 bg-white dark:border-navy-800 dark:bg-navy-950">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-navy-900 text-teal-300 dark:bg-teal-600 dark:text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 7.6 7.5 9.5 4.3-1.9 7.5-5 7.5-9.5V6L12 3Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="text-base font-semibold">{{ __('ui.brand') }}</span>
                </div>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-navy-500 dark:text-navy-300">{{ __('ui.footer.disclaimer') }}</p>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('ui.nav.learn') }}</h3>
                <ul class="mt-3 space-y-2 text-sm text-navy-600 dark:text-navy-300">
                    <li><a href="{{ route('content.index') }}" class="hover:text-teal-600">{{ __('ui.modules.check_title') }}</a></li>
                    <li><a href="{{ route('content.index') }}" class="hover:text-teal-600">{{ __('ui.modules.report_title') }}</a></li>
                    <li><a href="{{ route('reports.track') }}" class="hover:text-teal-600">{{ __('ui.modules.track_title') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-widest text-navy-400 dark:text-navy-300">{{ __('ui.nav.help') }}</h3>
                <ul class="mt-3 space-y-2 text-sm text-navy-600 dark:text-navy-300">
                    <li><a href="{{ route('home').'#help' }}" class="hover:text-teal-600">{{ __('ui.help.title') }}</a></li>
                    <li><a href="{{ route('reports.create') }}" class="hover:text-teal-600">{{ __('ui.nav.report') }}</a></li>
                    <li><a href="{{ url('/staff') }}" class="hover:text-teal-600">{{ __('ui.nav.staff') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-navy-100 py-5 dark:border-navy-800">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-navy-400 sm:flex-row sm:px-6 lg:px-8 dark:text-navy-300">
                <p>&copy; {{ date('Y') }} {{ __('ui.brand') }}. {{ __('ui.footer.rights') }}</p>
                <p>{{ __('ui.tagline') }}</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

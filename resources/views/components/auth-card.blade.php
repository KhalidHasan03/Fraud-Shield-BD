@props(['title', 'subtitle' => null])

<div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-2xl shadow-navy-900/10 sm:p-8 dark:border-navy-800 dark:bg-navy-900">
    <div class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ __('ui.nav.home') }}
        </a>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-navy-900 dark:text-white">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 text-sm leading-relaxed text-navy-500 dark:text-navy-300">{{ $subtitle }}</p>
        @endif
    </div>

    {{ $slot }}
</div>

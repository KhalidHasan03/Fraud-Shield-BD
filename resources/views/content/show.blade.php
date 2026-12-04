<x-layouts.app :title="$article->title()">
    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('content.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-300">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ __('content.back') }}
        </a>

        <header class="mt-6">
            @if ($article->category)
                <p class="text-xs font-semibold uppercase tracking-widest text-teal-700 dark:text-teal-300">{{ $article->category->name() }}</p>
            @endif
            <h1 class="mt-2 text-3xl font-bold leading-tight tracking-tight text-navy-900 sm:text-4xl dark:text-white">{{ $article->title() }}</h1>
            @if ($article->summary())
                <p class="mt-3 text-base leading-relaxed text-navy-600 dark:text-navy-200">{{ $article->summary() }}</p>
            @endif
            @if ($article->published_at)
                <p class="mt-3 text-xs text-navy-400 dark:text-navy-300">{{ __('content.published') }}: {{ $article->published_at->translatedFormat('d M Y') }}</p>
            @endif
        </header>

        <div class="prose prose-navy mt-8 max-w-none text-sm leading-relaxed text-navy-700 dark:prose-invert dark:text-navy-200">
            {!! nl2br(e($article->body())) !!}
        </div>

        <div class="mt-10 rounded-2xl bg-navy-900 p-6 dark:bg-navy-900">
            <h2 class="text-lg font-semibold text-white">{{ __('content.report_cta') }}</h2>
            <p class="mt-2 text-sm leading-relaxed text-navy-200">{{ __('content.disclaimer') }}</p>
            <a href="{{ route('reports.create') }}" class="mt-4 inline-flex items-center justify-center rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-700">{{ __('content.report_cta') }}</a>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-12 border-t border-navy-100 pt-8 dark:border-navy-800">
                <h2 class="text-lg font-bold tracking-tight text-navy-900 dark:text-white">{{ __('content.related') }}</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ($related as $item)
                        <li>
                            <a href="{{ route('content.show', $item->slug) }}" class="block rounded-xl border border-navy-100 p-4 text-sm font-semibold text-navy-800 transition hover:border-teal-300 hover:text-teal-700 dark:border-navy-800 dark:text-navy-100 dark:hover:text-teal-300">
                                {{ $item->title() }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</x-layouts.app>

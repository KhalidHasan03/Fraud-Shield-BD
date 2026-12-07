<x-layouts.app :title="__('content.title')">
    <section class="border-b border-white/10 bg-white/[0.04] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">
                {{ __('content.eyebrow') }}
            </span>
            <h1 class="mt-4 max-w-3xl text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">{{ __('content.title') }}</h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-slate-700 dark:text-slate-300">{{ __('content.subtitle') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $category)
                    <span class="inline-flex items-center rounded-full border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ $category->name() }}
                        <span class="ms-2 rounded-full bg-white/[0.04] px-1.5 py-0.5 text-[10px] text-slate-400">{{ $category->articles_count }}</span>
                    </span>
                @endforeach
            </div>
        @endif

        <h2 class="mt-10 text-xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('content.latest') }}</h2>

        @if ($articles->isEmpty())
            <p class="mt-4 text-sm text-slate-400">{{ __('content.no_articles') }}</p>
        @else
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="flex flex-col rounded-2xl border border-white/10 bg-white/[0.04] p-6 shadow-black/10 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-xl hover:shadow-teal-900/5">
                        @if ($article->category)
                            <p class="text-xs font-semibold uppercase tracking-widest text-teal-300">{{ $article->category->name() }}</p>
                        @endif
                        <h3 class="mt-3 text-lg font-semibold leading-snug text-slate-900 dark:text-white">
                            <a href="{{ route('content.show', $article->slug) }}" class="hover:text-teal-300">{{ $article->title() }}</a>
                        </h3>
                        @if ($article->summary())
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">{{ $article->summary() }}</p>
                        @endif
                        <a href="{{ route('content.show', $article->slug) }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-teal-300 hover:text-teal-200">
                            {{ __('content.read_more') }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif

        <p class="mt-10 rounded-xl border border-amber-200/70 bg-amber-50/70 px-4 py-3 text-xs leading-relaxed text-amber-900 dark:text-amber-100">
            {{ __('content.disclaimer') }}
        </p>
    </section>
</x-layouts.app>

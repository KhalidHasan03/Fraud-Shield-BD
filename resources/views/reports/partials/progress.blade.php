@props(['current' => 1])

<ol class="grid grid-cols-3 gap-2 text-center text-xs font-semibold" aria-label="{{ __('report.title') }}">
    @foreach ([1 => __('report.steps.1'), 2 => __('report.steps.2'), 3 => __('report.steps.3')] as $step => $label)
        <li @class([
            'rounded-xl border px-2 py-3 transition',
            'border-teal-500/40 bg-teal-500/10 text-teal-700 dark:text-teal-300 shadow-sm' => $current === $step,
            'border-slate-200 bg-white/70 text-slate-500 dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-400' => $current !== $step,
        ])>
            <span class="block text-[10px] uppercase tracking-widest">{{ __('report.progress', ['current' => $step]) }}</span>
            <span class="mt-1 block">{{ $label }}</span>
        </li>
    @endforeach
</ol>

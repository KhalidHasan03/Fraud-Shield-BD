@props(['current' => 1])

<ol class="grid grid-cols-3 gap-2 text-center text-xs font-semibold">
    @foreach ([1 => __('report.steps.1'), 2 => __('report.steps.2'), 3 => __('report.steps.3')] as $step => $label)
        <li @class([
            'rounded-xl border px-2 py-3',
            'border-teal-500 bg-teal-50 text-teal-800 dark:border-teal-500 dark:bg-teal-900/30 dark:text-teal-200' => $current === $step,
            'border-navy-100 text-navy-400 dark:border-navy-800 dark:text-navy-500' => $current !== $step,
        ])>
            <span class="block text-[10px] uppercase tracking-widest">{{ __('report.progress', ['current' => $step]) }}</span>
            <span class="mt-1 block">{{ $label }}</span>
        </li>
    @endforeach
</ol>

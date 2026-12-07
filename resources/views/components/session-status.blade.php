@if (session('status'))
    <div {{ $attributes->merge(['class' => 'mb-5 rounded-xl border border-emerald-400/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200']) }} role="status">
        {{ session('status') }}
    </div>
@endif

@props(['status', 'label' => null])

@php
    $map = [
        'submitted' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
        'under_review' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'needs_info' => 'bg-orange-500/15 text-orange-300 border-orange-500/30',
        'verified' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'rejected' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        'duplicate' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        'awaiting_contact_verification' => 'bg-violet-500/15 text-violet-300 border-violet-500/30',
        'draft' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        'open' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
        'triaged' => 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30',
        'investigating' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'pending_partner' => 'bg-violet-500/15 text-violet-300 border-violet-500/30',
        'resolved' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'closed' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        'archived' => 'bg-slate-500/15 text-slate-400 border-slate-500/30',
        'reported' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'disputed' => 'bg-orange-500/15 text-orange-300 border-orange-500/30',
        'cleared' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'no_reports' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        'active' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'suspended' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        'deactivated' => 'bg-slate-500/15 text-slate-300 border-slate-500/30',
        'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'in_review' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
        'completed' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
    ];
    $class = $map[$status] ?? 'bg-slate-500/15 text-slate-300 border-slate-500/30';
    $text = $label ?? __('dashboard.status.'.$status);
@endphp

<span class="inline-flex items-center rounded-md border px-2 py-0.5 font-mono text-[10px] font-medium uppercase tracking-wider {{ $class }}">{{ $text }}</span>

@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Members — BodyMaxxing')

@section('content')
<div class="mb-5 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Members</h1>
        <p class="text-sm text-muted mt-0.5">{{ $members->count() }} member{{ $members->count() === 1 ? '' : 's' }} found</p>
    </div>
    <a href="{{ route('owner.members.create') }}" class="btn-primary text-sm w-full sm:w-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add Member
    </a>
</div>

<!-- Search & Pill Filter Bar -->
<form method="GET" action="{{ route('owner.members.index') }}" class="card p-3.5 sm:p-4 mb-5 space-y-3">
    <div class="flex flex-col sm:flex-row gap-2.5">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, phone, or token..." class="input-gb flex-1">
        <input type="hidden" name="filter" value="{{ $filter }}">
        <button type="submit" class="btn-secondary w-full sm:w-auto px-5">Search</button>
    </div>
    <div class="flex gap-2 overflow-x-auto no-scrollbar">
        @foreach(['all' => 'All Members', 'active' => 'Active', 'expired' => 'Expired'] as $key => $label)
            <a href="{{ route('owner.members.index', ['filter' => $key, 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition {{ $filter === $key ? 'bento-orange text-white' : 'bg-[var(--soft)] text-muted hover:text-ink border border-[var(--line)]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</form>

<!-- Mobile Card List (Zero Horizontal Scroll!) -->
<div class="grid gap-3 md:hidden">
    @forelse($members as $m)
        @php $initials = collect(explode(' ', trim($m->name)))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode(''); @endphp
        <a href="{{ route('owner.members.show', $m) }}" class="card p-4 block active:scale-[.99] transition">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-[var(--soft)] border border-[var(--line)] flex items-center justify-center text-xs font-extrabold text-[var(--o)] flex-shrink-0">
                        {{ $initials ?: 'M' }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-sm truncate">{{ $m->name }}</div>
                        <div class="text-xs text-muted truncate">{{ $m->whatsapp_number }}</div>
                    </div>
                </div>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full flex-shrink-0 {{ $m->isActive() ? 'badge-green' : 'badge-red' }}">
                    {{ $m->isActive() ? 'Active' : 'Expired' }}
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-[var(--line)] grid grid-cols-3 gap-2 text-xs">
                <div><span class="text-muted block">Token</span><code class="font-mono font-bold text-[var(--o)]">{{ $m->member_token }}</code></div>
                <div><span class="text-muted block">Expiry</span><span class="font-semibold">{{ $m->expiry_date?->format('d M y') }}</span></div>
                <div class="text-right"><span class="text-muted block">PT Bal.</span><span class="font-semibold">{{ $m->pt_balance }}</span></div>
            </div>
        </a>
    @empty
        <div class="card p-10 text-center text-sm text-muted">No members found.</div>
    @endforelse
</div>

<!-- Desktop Minimal Table -->
<div class="hidden md:block card overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="text-[11px] uppercase tracking-wider text-muted border-b border-[var(--line)] bg-[var(--soft)]/50">
            <tr>
                <th class="px-5 py-3.5 font-semibold">Member</th>
                <th class="px-5 py-3.5 font-semibold">Token</th>
                <th class="px-5 py-3.5 font-semibold">Expiry</th>
                <th class="px-5 py-3.5 font-semibold">PT Bal.</th>
                <th class="px-5 py-3.5 font-semibold">Status</th>
                <th class="px-5 py-3.5 font-semibold text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[var(--line)]">
            @forelse($members as $m)
                <tr class="hover:bg-[var(--soft)]/45 transition">
                    <td class="px-5 py-3.5">
                        <div class="font-semibold">{{ $m->name }}</div>
                        <div class="text-xs text-muted">{{ $m->whatsapp_number }}</div>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-[var(--o)] font-bold">{{ $m->member_token }}</td>
                    <td class="px-5 py-3.5">{{ $m->expiry_date?->format('d M Y') }}</td>
                    <td class="px-5 py-3.5">{{ $m->pt_balance }}</td>
                    <td class="px-5 py-3.5">
                        <span class="text-[11px] px-2.5 py-0.5 rounded-full {{ $m->isActive() ? 'badge-green' : 'badge-red' }}">
                            {{ $m->isActive() ? 'Active' : 'Expired' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('owner.members.show', $m) }}" class="text-xs font-semibold text-[var(--o)] hover:underline">Manage →</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-muted">No members found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

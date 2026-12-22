@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Owner Dashboard — BodyMaxxing')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <div class="text-xs text-[var(--o)] font-extrabold uppercase tracking-wider mb-1">{{ $owner->gym_name }}</div>
        <h1 class="text-3xl font-extrabold tracking-tight">Hi {{ $owner->owner_name }}!</h1>
        <p class="text-sm text-muted mt-1">
            Plan expires: <strong class="text-ink">{{ $owner->expiry_date?->format('d M Y') ?? 'Not set' }}</strong>
            @if($owner->owner_referral_code)
                • Referral: <code class="text-[var(--o)] font-bold">{{ $owner->owner_referral_code }}</code>
                <button type="button" onclick="copyText('{{ $owner->owner_referral_code }}', this)" class="text-xs underline text-muted hover:text-[var(--o)] ml-1">Copy</button>
            @endif
        </p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('owner.members.create') }}" class="btn-primary text-sm">+ Add Member</a>
        <a href="{{ route('owner.qr') }}" class="btn-secondary text-sm">Check-in QR</a>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bento-orange p-5">
        <div class="text-xs uppercase tracking-wider opacity-90 font-semibold">Monthly Revenue</div>
        <div class="text-3xl font-extrabold mt-2">₹{{ number_format($stats['monthlyRevenue']) }}</div>
        <div class="text-xs opacity-85 mt-1">{{ $stats['momGrowth'] >= 0 ? '+' : '' }}{{ $stats['momGrowth'] }}% MoM</div>
    </div>
    <div class="bento-blue p-5">
        <div class="text-xs uppercase tracking-wider opacity-90 font-semibold">Active Members</div>
        <div class="text-3xl font-extrabold mt-2">{{ $stats['activeMembers'] }}</div>
        <div class="text-xs opacity-85 mt-1">Synced to PWA</div>
    </div>
    <div class="bento-lime p-5">
        <div class="text-xs uppercase tracking-wider opacity-75 font-bold">New This Month</div>
        <div class="text-3xl font-extrabold mt-2">{{ $stats['newMembersThisMonth'] }}</div>
        <div class="text-xs opacity-80 mt-1">Total: {{ $stats['totalMembers'] }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted uppercase tracking-wider font-semibold">Expired Members</div>
        <div class="text-3xl font-extrabold mt-2 text-red-600 dark:text-red-600 dark:text-red-400">{{ $stats['expiredMembers'] }}</div>
        <div class="text-xs text-muted mt-1">Needs renewal</div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg">Recent Members</h2>
            <a href="{{ route('owner.members.index') }}" class="text-xs text-[var(--o)] font-semibold hover:underline">View all</a>
        </div>
        <div class="divide-y divide-[var(--line)]">
            @forelse($recentMembers as $m)
                <a href="{{ route('owner.members.show', $m) }}" class="py-3 flex items-center justify-between hover:bg-highlight/50 px-2 rounded-xl transition">
                    <div>
                        <div class="font-semibold">{{ $m->name }}</div>
                        <div class="text-xs text-muted">{{ $m->whatsapp_number }} • Token: <span class="font-mono font-bold text-[var(--o)]">{{ $m->member_token }}</span></div>
                    </div>
                    <span class="text-xs px-2.5 py-0.5 rounded-full {{ $m->isActive() ? 'badge-green' : 'badge-red' }}">
                        {{ $m->isActive() ? 'Active' : 'Expired' }}
                    </span>
                </a>
            @empty
                <p class="text-sm text-muted py-6 text-center">No members yet. Add your first member!</p>
            @endforelse
        </div>
    </div>

    <div class="card p-6 space-y-4">
        <h2 class="font-bold text-lg">Quick Actions</h2>
        <div class="space-y-2.5">
            <a href="{{ route('owner.members.create') }}" class="btn-primary w-full text-sm">Add New Member</a>
            <a href="{{ route('owner.workouts') }}" class="btn-secondary w-full text-sm">🏋️ Essential Workouts (Select Splits)</a>
            <a href="{{ route('owner.analytics') }}" class="btn-secondary w-full text-sm">View Revenue Analytics</a>
            <a href="{{ route('owner.products.index') }}" class="btn-secondary w-full text-sm">Manage Products &amp; PT</a>
            <a href="{{ route('owner.payment-settings') }}" class="btn-secondary w-full text-sm">Set My Gym UPI / QR</a>
        </div>
        @if($owner->successful_owner_referrals > 0)
            <div class="mt-4 p-3.5 rounded-2xl badge-green text-xs">
                You have <strong>{{ $owner->successful_owner_referrals }}</strong> owner referral(s) = <strong>{{ $owner->referralDiscountPercent() }}% off</strong> your renewal!
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Dashboard — BodyMaxxing')

@section('content')
@php
    $daysLeft = $owner->expiry_date ? (int) now()->startOfDay()->diffInDays($owner->expiry_date->copy()->startOfDay(), false) : null;
@endphp

<!-- Minimal Executive Header -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2 mb-1.5">
            <span class="text-xs font-bold uppercase tracking-wider text-[var(--o)]">{{ $owner->gym_name }}</span>
            @if($daysLeft !== null)
                <span class="text-[11px] px-2.5 py-0.5 rounded-full {{ $daysLeft > 7 ? 'badge-green' : ($daysLeft >= 0 ? 'badge-amber' : 'badge-red') }}">
                    {{ $daysLeft >= 0 ? $daysLeft.'d left' : 'Expired' }}
                </span>
            @endif
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Welcome, {{ $owner->owner_name }}</h1>
        @if($owner->owner_referral_code)
            <div class="mt-2 inline-flex items-center gap-2 rounded-full border border-[var(--line)] bg-[var(--card)]/75 px-3 py-1 text-xs">
                <span class="text-muted">Referral</span>
                <code class="font-mono font-bold text-[var(--o)]">{{ $owner->owner_referral_code }}</code>
                <button type="button" onclick="copyText('{{ $owner->owner_referral_code }}', this)" class="text-ink font-semibold hover:text-[var(--o)] transition">Copy</button>
            </div>
        @endif
    </div>
    <div class="grid grid-cols-2 sm:flex gap-2.5 w-full sm:w-auto">
        <a href="{{ route('owner.members.create') }}" class="btn-primary text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Member
        </a>
        <a href="{{ route('owner.qr') }}" class="btn-secondary text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
            Check-in QR
        </a>
    </div>
</div>

<!-- Bento KPI Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
    <div class="bento-orange p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-85 font-semibold">Monthly Revenue</div>
        <div class="text-2xl sm:text-3xl font-extrabold mt-2">₹{{ number_format($stats['monthlyRevenue']) }}</div>
        <div class="text-[11.5px] opacity-85 mt-1.5">{{ $stats['momGrowth'] >= 0 ? '+' : '' }}{{ $stats['momGrowth'] }}% vs last mo</div>
    </div>
    <div class="bento-blue p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-85 font-semibold">Active Members</div>
        <div class="text-2xl sm:text-3xl font-extrabold mt-2">{{ $stats['activeMembers'] }}</div>
        <div class="text-[11.5px] opacity-85 mt-1.5">{{ $stats['totalMembers'] }} total enrolled</div>
    </div>
    <div class="bento-lime p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-75 font-bold">New This Month</div>
        <div class="text-2xl sm:text-3xl font-extrabold mt-2">{{ $stats['newMembersThisMonth'] }}</div>
        <div class="text-[11.5px] opacity-80 mt-1.5">Growing strong</div>
    </div>
    <a href="{{ route('owner.members.index', ['filter' => 'expired']) }}" class="card p-4 sm:p-5 hover:border-[var(--o)] transition">
        <div class="text-[11px] text-muted uppercase tracking-wider font-semibold">Expired</div>
        <div class="text-2xl sm:text-3xl font-extrabold mt-2 text-red-600 dark:text-red-400">{{ $stats['expiredMembers'] }}</div>
        <div class="text-[11.5px] text-muted mt-1.5">Tap to follow up →</div>
    </a>
</div>

<!-- Main Two-Column Content -->
<div class="grid lg:grid-cols-3 gap-5">
    <!-- Recent Members -->
    <div class="lg:col-span-2 card p-5 sm:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base">Recent Members</h2>
            <a href="{{ route('owner.members.index') }}" class="text-xs text-[var(--o)] font-semibold hover:underline">View all →</a>
        </div>
        <div class="divide-y divide-[var(--line)]">
            @forelse($recentMembers as $m)
                @php $initials = collect(explode(' ', trim($m->name)))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode(''); @endphp
                <a href="{{ route('owner.members.show', $m) }}" class="py-3 flex items-center justify-between gap-3 hover:bg-[var(--soft)]/60 -mx-2 px-2 rounded-xl transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-[var(--soft)] border border-[var(--line)] flex items-center justify-center text-xs font-extrabold text-[var(--o)] flex-shrink-0">
                            {{ $initials ?: 'M' }}
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-sm truncate">{{ $m->name }}</div>
                            <div class="text-xs text-muted truncate">{{ $m->whatsapp_number }} · <span class="font-mono font-semibold text-ink">{{ $m->member_token }}</span></div>
                        </div>
                    </div>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full flex-shrink-0 {{ $m->isActive() ? 'badge-green' : 'badge-red' }}">
                        {{ $m->isActive() ? 'Active' : 'Expired' }}
                    </span>
                </a>
            @empty
                <div class="py-10 text-center">
                    <p class="text-sm text-muted mb-3">No members yet. Add your first gym member to get started.</p>
                    <a href="{{ route('owner.members.create') }}" class="btn-primary text-sm">+ Add First Member</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Clean Quick Actions -->
    <div class="card p-5 sm:p-6">
        <h2 class="font-bold text-base mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 gap-2.5">
            @php
                $quick = [
                    ['route' => 'owner.members.create', 'label' => 'Add Member', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
                    ['route' => 'owner.workouts', 'label' => 'Workouts', 'icon' => 'M4 8h2v8H4V8zm14 0h2v8h-2V8zM2 10h2v4H2v-4zm18 0h2v4h-2v-4zM6 11h12v2H6v-2z'],
                    ['route' => 'owner.analytics', 'label' => 'Analytics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['route' => 'owner.products.index', 'label' => 'Store & PT', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['route' => 'owner.payment-settings', 'label' => 'UPI Setup', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                    ['route' => 'owner.renew', 'label' => 'Renew Plan', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ];
            @endphp
            @foreach($quick as $q)
                <a href="{{ route($q['route']) }}" class="flex flex-col items-start gap-2.5 p-3.5 rounded-2xl bg-[var(--soft)]/80 border border-[var(--line)] hover:border-[var(--o)] transition">
                    <div class="w-8 h-8 rounded-xl bg-[var(--card)] border border-[var(--line)] flex items-center justify-center text-[var(--o)]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $q['icon'] }}"/></svg>
                    </div>
                    <span class="text-xs font-semibold">{{ $q['label'] }}</span>
                </a>
            @endforeach
        </div>
        @if($owner->successful_owner_referrals > 0)
            <div class="mt-4 p-3 rounded-xl badge-green text-xs">
                <strong>{{ $owner->successful_owner_referrals }}</strong> referral(s) earned = <strong>{{ $owner->referralDiscountPercent() }}% off</strong> renewal.
            </div>
        @endif
    </div>
</div>
@endsection

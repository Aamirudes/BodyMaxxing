@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Admin Dashboard — BodyMaxxing')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
        <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Platform Admin</span>
        <h1 class="text-3xl font-extrabold tracking-tight">Admin Dashboard</h1>
        <p class="text-sm text-muted mt-1">Manage gym owners, renewals, free-trial codes, and your UPI payment settings.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.exercises') }}" class="btn-secondary text-sm">🏋️ Exercises &amp; GIFs</a>
        <a href="{{ route('admin.settings') }}" class="btn-primary text-sm">Configure UPI &amp; Fee</a>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('admin.renewals') }}" class="bento-orange p-5 hover:opacity-95 transition">
        <div class="text-xs uppercase tracking-wider opacity-90 font-semibold">Pending Renewals</div>
        <div class="text-4xl font-extrabold mt-2">{{ $renewalsCount }}</div>
        <div class="text-xs opacity-85 mt-2">Tap to review proofs →</div>
    </a>
    <a href="{{ route('admin.approved') }}" class="bento-blue p-5 hover:opacity-95 transition">
        <div class="text-xs uppercase tracking-wider opacity-90 font-semibold">Active Gyms</div>
        <div class="text-4xl font-extrabold mt-2">{{ $approvedCount }}</div>
        <div class="text-xs opacity-85 mt-2">Live subscriptions →</div>
    </a>
    <div class="bento-lime p-5">
        <div class="text-xs uppercase tracking-wider opacity-75 font-bold">Total Members</div>
        <div class="text-4xl font-extrabold mt-2">{{ $totalMembers }}</div>
        <div class="text-xs opacity-80 mt-2">Synced on BodyMaxxing</div>
    </div>
    <a href="{{ route('admin.pending') }}" class="card p-5 hover:border-[var(--o)] transition">
        <div class="text-xs text-muted uppercase tracking-wider font-semibold">Pending Approvals</div>
        <div class="text-3xl font-extrabold mt-2 text-amber-600 dark:text-amber-400">{{ $pendingCount }}</div>
    </a>
    <a href="{{ route('admin.locked') }}" class="card p-5 hover:border-[var(--o)] transition">
        <div class="text-xs text-muted uppercase tracking-wider font-semibold">Locked Gyms</div>
        <div class="text-3xl font-extrabold mt-2 text-red-600 dark:text-red-400">{{ $lockedCount }}</div>
    </a>
    <a href="{{ route('admin.codes') }}" class="card p-5 hover:border-[var(--o)] transition">
        <div class="text-xs text-muted uppercase tracking-wider font-semibold">Unused Trial Codes</div>
        <div class="text-3xl font-extrabold mt-2">{{ $unusedCodes }}</div>
    </a>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Active Payment Settings</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-[var(--line)]">
                <span class="text-muted">Monthly Fee</span>
                <span class="font-extrabold text-[var(--o)]">₹{{ $settings->monthly_fee }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[var(--line)]">
                <span class="text-muted">Admin UPI ID</span>
                <span class="font-mono font-semibold">{{ $settings->admin_upi_id ?: 'Not set yet' }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-[var(--line)]">
                <span class="text-muted">QR Code Uploaded</span>
                <span>{!! $settings->global_qr_url ? '<span class="text-emerald-600 dark:text-emerald-400 font-semibold">Yes</span>' : '<span class="text-amber-600 dark:text-amber-400 font-semibold">No — upload in Settings</span>' !!}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-muted">App Version</span>
                <span class="font-semibold">v{{ $settings->latest_app_version ?: '1.0.0' }}</span>
            </div>
        </div>
    </div>

    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg">Recent Pending Requests</h2>
            <a href="{{ route('admin.pending') }}" class="text-xs text-[var(--o)] font-semibold hover:underline">View all</a>
        </div>
        @forelse($recentPending as $owner)
            <div class="flex items-center justify-between py-3 border-b border-[var(--line)] last:border-0">
                <div>
                    <div class="font-semibold">{{ $owner->gym_name }}</div>
                    <div class="text-xs text-muted">{{ $owner->owner_name }} • {{ $owner->mobile }}</div>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full {{ $owner->is_free_trial ? 'badge-lime' : 'badge-amber' }}">
                    {{ $owner->is_free_trial ? 'Trial Code' : 'Paid' }}
                </span>
            </div>
        @empty
            <p class="text-sm text-muted">No pending owner registrations right now.</p>
        @endforelse
    </div>
</div>
@endsection

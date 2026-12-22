@extends('layouts.app', ['portal' => 'owner'])
@section('title', $member->name.' — BodyMaxxing')

@section('content')
@php
    $waNum = preg_replace('/[^0-9]/', '', $member->whatsapp_number);
    $welcomeMsg = urlencode("Welcome to {$owner->gym_name}, {$member->name}! Your Member Arena token is: {$member->member_token}. Login at: ".route('member.login'));
    $renewMsg = urlencode("Hi {$member->name}, your membership at {$owner->gym_name} expires on ".$member->expiry_date?->format('d M Y').". Please renew soon via UPI or front desk!");
@endphp

<div class="mb-6 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
    <div>
        <a href="{{ route('owner.members.index') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back to Members</a>
        <div class="flex flex-wrap items-center gap-3 mt-2">
            <h1 class="text-3xl font-extrabold">{{ $member->name }}</h1>
            <span class="text-xs px-2.5 py-1 rounded-full {{ $member->isActive() ? 'badge-green' : 'badge-red' }}">
                {{ $member->isActive() ? 'Active' : 'Expired' }}
            </span>
        </div>
        <p class="text-sm text-muted mt-1">{{ $member->whatsapp_number }} • Token: <code class="text-[var(--o)] font-bold">{{ $member->member_token }}</code> • Referral: <code class="text-ink">{{ $member->referral_code }}</code></p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="https://wa.me/{{ $waNum }}?text={{ $welcomeMsg }}" target="_blank" class="btn-secondary text-sm">Send Token (WhatsApp)</a>
        <a href="https://wa.me/{{ $waNum }}?text={{ $renewMsg }}" target="_blank" class="btn-secondary text-sm">Remind (WhatsApp)</a>
        <form method="POST" action="{{ route('owner.members.delete', $member) }}" onsubmit="return confirm('Delete this member?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger text-sm">Delete</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-4">
        <div class="text-xs text-muted">Expiry Date</div>
        <div class="text-lg font-bold mt-1">{{ $member->expiry_date?->format('d M Y') }}</div>
    </div>
    <div class="card p-4">
        <div class="text-xs text-muted">Current Streak</div>
        <div class="text-lg font-bold mt-1 text-[var(--o)]">{{ $member->streak_current }} days (Max: {{ $member->streak_max }})</div>
    </div>
    <div class="card p-4">
        <div class="text-xs text-muted">PT Balance</div>
        <div class="text-lg font-bold mt-1">{{ $member->pt_balance }} sessions</div>
    </div>
    <div class="card p-4">
        <div class="text-xs text-muted">Assigned Trainer</div>
        <div class="text-lg font-bold mt-1">{{ $member->assigned_trainer ?: '—' }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-6">
    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Extend Membership</h2>
        @if(!$member->isActive() && $unpaidAttendances > 0)
            <div class="mb-4 p-3 rounded-xl badge-amber text-xs">
                This member checked in <strong>{{ $unpaidAttendances }} time(s)</strong> after expiry.
            </div>
        @endif
        <form method="POST" action="{{ route('owner.members.extend', $member) }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-muted mb-1">Months</label>
                    <input type="number" name="months" value="1" min="1" max="36" required class="input-gb">
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">Amount Paid (₹)</label>
                    <input type="number" name="amount_paid" value="0" min="0" step="0.01" required class="input-gb">
                </div>
            </div>
            @if(!$member->isActive())
                <div>
                    <label class="block text-xs text-muted mb-1">Deduct Unpaid Days</label>
                    <input type="number" name="deducted_days" value="{{ $unpaidAttendances }}" min="0" class="input-gb">
                </div>
            @endif
            <button type="submit" class="btn-primary w-full py-2.5 text-sm">Extend Membership</button>
        </form>
    </div>

    <div class="card p-6 space-y-4">
        <h2 class="font-bold text-lg">Personal Training (PT) Controls</h2>
        <form method="POST" action="{{ route('owner.members.pt', $member) }}" class="space-y-3">
            @csrf
            <div class="grid grid-cols-3 gap-2">
                <select name="action" class="input-gb text-sm">
                    <option value="DEDUCT">Deduct</option>
                    <option value="ADD">Add</option>
                    <option value="ASSIGN_TRAINER">Trainer</option>
                </select>
                <input type="number" name="amount" value="1" min="0" class="input-gb text-sm" placeholder="Sessions">
                <input type="number" name="price" value="0" min="0" class="input-gb text-sm" placeholder="Price ₹">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <input type="text" name="trainer_name" value="{{ $member->assigned_trainer }}" class="input-gb text-sm" placeholder="Trainer Name">
                <input type="text" name="notes" class="input-gb text-sm" placeholder="Notes (optional)">
            </div>
            <button type="submit" class="btn-secondary w-full py-2.5 text-sm">Apply PT Action</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Payment & Extension History</h2>
        <div class="space-y-2 text-sm">
            @forelse(array_reverse($member->history ?? []) as $h)
                <div class="flex justify-between py-2 border-b border-[var(--line)] last:border-0">
                    <div>
                        <span class="font-semibold">{{ ($h['duration'] ?? 0) > 0 ? ($h['duration'].' mo') : 'PT / Custom' }}</span>
                        @if(!empty($h['deductedDays'])) <span class="text-xs text-amber-600 dark:text-amber-400">(-{{ $h['deductedDays'] }}d)</span> @endif
                        <div class="text-xs text-muted">{{ isset($h['extendedOn']) ? \Carbon\Carbon::parse($h['extendedOn'])->format('d M Y') : '' }}</div>
                    </div>
                    <div class="font-bold text-[var(--o)]">₹{{ $h['amountPaid'] ?? 0 }}</div>
                </div>
            @empty
                <p class="text-muted text-sm">No history yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Personal Records & PT Log</h2>
        <div class="grid grid-cols-3 gap-2 mb-4">
            @foreach(['Bench Press', 'Squat', 'Deadlift'] as $ex)
                @php $pr = collect($member->prs ?? [])->firstWhere('exercise', $ex); @endphp
                <div class="bg-[var(--soft)] border border-[var(--line)] rounded-xl p-3 text-center">
                    <div class="text-[11px] text-muted">{{ $ex }}</div>
                    <div class="font-extrabold text-[var(--o)] mt-1">{{ $pr ? $pr['weight'].' kg' : '—' }}</div>
                </div>
            @endforeach
        </div>
        <div class="space-y-2 text-xs max-h-48 overflow-y-auto">
            @forelse(array_reverse($member->pt_history ?? []) as $pt)
                <div class="py-1.5 border-b border-[var(--line)] flex justify-between">
                    <span><strong>{{ $pt['action'] ?? '' }}</strong> {{ $pt['notes'] ?? '' }}</span>
                    <span class="text-muted">{{ isset($pt['date']) ? \Carbon\Carbon::parse($pt['date'])->format('d M') : '' }}</span>
                </div>
            @empty
                <p class="text-muted">No PT logs yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

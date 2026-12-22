@extends('layouts.app', ['portal' => 'owner'])
@section('title', $member->name.' — BodyMaxxing')

@section('content')
@php
    $waNum = preg_replace('/[^0-9]/', '', $member->whatsapp_number);
    $welcomeMsg = urlencode("Welcome to {$owner->gym_name}, {$member->name}! Your Member Arena token is: {$member->member_token}. Download the app: https://bodymaxing.vercel.app/");
    $renewMsg = urlencode("Hi {$member->name}, your membership at {$owner->gym_name} expires on ".$member->expiry_date?->format('d M Y').". Please renew soon via UPI or front desk!");
    $initials = collect(explode(' ', trim($member->name)))->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('');
@endphp

<a href="{{ route('owner.members.index') }}" class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-[var(--o)] mb-3">← Back to Members</a>

<!-- Profile Header Card -->
<div class="card p-5 mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-center gap-4 min-w-0">
        <div class="w-14 h-14 rounded-2xl bento-orange flex items-center justify-center text-lg font-extrabold text-white flex-shrink-0">
            {{ $initials ?: 'M' }}
        </div>
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl sm:text-2xl font-extrabold truncate">{{ $member->name }}</h1>
                <span class="text-[11px] px-2.5 py-0.5 rounded-full {{ $member->isActive() ? 'badge-green' : 'badge-red' }}">
                    {{ $member->isActive() ? 'Active' : 'Expired' }}
                </span>
            </div>
            <div class="text-xs text-muted mt-1">{{ $member->whatsapp_number }}</div>
            <div class="flex flex-wrap items-center gap-2 mt-2 text-[11px]">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[var(--soft)] border border-[var(--line)]">
                    Token <code class="font-mono font-bold text-[var(--o)]">{{ $member->member_token }}</code>
                    <button type="button" onclick="copyText('{{ $member->member_token }}', this)" class="font-semibold hover:text-[var(--o)]">Copy</button>
                </span>
                @if($member->referral_code)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[var(--soft)] border border-[var(--line)]">
                        Ref <code class="font-mono font-semibold">{{ $member->referral_code }}</code>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:flex gap-2 w-full lg:w-auto">
        <a href="https://wa.me/{{ $waNum }}?text={{ $welcomeMsg }}" target="_blank" class="btn-primary text-xs sm:text-sm">Send Token</a>
        <a href="https://wa.me/{{ $waNum }}?text={{ $renewMsg }}" target="_blank" class="btn-secondary text-xs sm:text-sm">WhatsApp Remind</a>
        <form method="POST" action="{{ route('owner.members.delete', $member) }}" class="col-span-2 sm:col-span-1" onsubmit="return confirm('Delete {{ $member->name }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger w-full sm:w-auto text-xs sm:text-sm min-h-[44px]">Delete</button>
        </form>
    </div>
</div>

<!-- Stats Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
    <div class="card p-4">
        <div class="text-[11px] uppercase tracking-wider text-muted font-semibold">Expiry Date</div>
        <div class="text-base sm:text-lg font-extrabold mt-1">{{ $member->expiry_date?->format('d M Y') }}</div>
    </div>
    <div class="card p-4">
        <div class="text-[11px] uppercase tracking-wider text-muted font-semibold">Streak</div>
        <div class="text-base sm:text-lg font-extrabold mt-1 text-[var(--o)]">{{ $member->streak_current }}d <span class="text-xs font-medium text-muted">(Max {{ $member->streak_max }}d)</span></div>
    </div>
    <div class="card p-4">
        <div class="text-[11px] uppercase tracking-wider text-muted font-semibold">PT Balance</div>
        <div class="text-base sm:text-lg font-extrabold mt-1">{{ $member->pt_balance }} sessions</div>
    </div>
    <div class="card p-4">
        <div class="text-[11px] uppercase tracking-wider text-muted font-semibold">Trainer</div>
        <div class="text-base sm:text-lg font-extrabold mt-1 truncate">{{ $member->assigned_trainer ?: 'Unassigned' }}</div>
    </div>
</div>

<!-- Actions Grid -->
<div class="grid lg:grid-cols-2 gap-5 mb-5">
    <div class="card p-5 sm:p-6">
        <h2 class="font-bold text-base mb-4">Extend Membership</h2>
        @if(!$member->isActive() && $unpaidAttendances > 0)
            <div class="mb-4 p-3 rounded-xl badge-amber text-xs">
                Checked in <strong>{{ $unpaidAttendances }} time(s)</strong> after expiry.
            </div>
        @endif
        <form method="POST" action="{{ route('owner.members.extend', $member) }}" class="space-y-3.5">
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
            <button type="submit" class="btn-primary w-full">Extend Membership</button>
        </form>
    </div>

    <div class="card p-5 sm:p-6">
        <h2 class="font-bold text-base mb-4">Personal Training (PT)</h2>
        <form method="POST" action="{{ route('owner.members.pt', $member) }}" class="space-y-3.5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs text-muted mb-1">Action</label>
                    <select name="action" class="input-gb">
                        <option value="DEDUCT">Deduct</option>
                        <option value="ADD">Add</option>
                        <option value="ASSIGN_TRAINER">Assign Trainer</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">Sessions</label>
                    <input type="number" name="amount" value="1" min="0" class="input-gb">
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">Price (₹)</label>
                    <input type="number" name="price" value="0" min="0" class="input-gb">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-muted mb-1">Trainer Name</label>
                    <input type="text" name="trainer_name" value="{{ $member->assigned_trainer }}" class="input-gb" placeholder="Optional">
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">Notes</label>
                    <input type="text" name="notes" class="input-gb" placeholder="Optional">
                </div>
            </div>
            <button type="submit" class="btn-secondary w-full">Apply PT Action</button>
        </form>
    </div>
</div>

<!-- History & PRs -->
<div class="grid lg:grid-cols-2 gap-5">
    <div class="card p-5 sm:p-6">
        <h2 class="font-bold text-base mb-4">Payment History</h2>
        <div class="divide-y divide-[var(--line)] text-sm">
            @forelse(array_reverse($member->history ?? []) as $h)
                <div class="flex justify-between items-center py-2.5">
                    <div>
                        <span class="font-semibold">{{ ($h['duration'] ?? 0) > 0 ? ($h['duration'].' mo plan') : 'PT / Custom' }}</span>
                        @if(!empty($h['deductedDays'])) <span class="text-xs text-amber-600 dark:text-amber-400">(-{{ $h['deductedDays'] }}d)</span> @endif
                        <div class="text-xs text-muted">{{ isset($h['extendedOn']) ? \Carbon\Carbon::parse($h['extendedOn'])->format('d M Y') : '' }}</div>
                    </div>
                    <div class="font-extrabold text-[var(--o)]">₹{{ number_format($h['amountPaid'] ?? 0) }}</div>
                </div>
            @empty
                <p class="text-muted text-sm py-4 text-center">No payments recorded yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-5 sm:p-6">
        <h2 class="font-bold text-base mb-4">Personal Records &amp; PT Log</h2>
        <div class="grid grid-cols-3 gap-2.5 mb-4">
            @foreach(['Bench Press', 'Squat', 'Deadlift'] as $ex)
                @php $pr = collect($member->prs ?? [])->firstWhere('exercise', $ex); @endphp
                <div class="bg-[var(--soft)] border border-[var(--line)] rounded-xl p-3 text-center">
                    <div class="text-[10.5px] text-muted truncate">{{ $ex }}</div>
                    <div class="font-extrabold text-[var(--o)] mt-1 text-sm sm:text-base">{{ $pr ? $pr['weight'].' kg' : '—' }}</div>
                </div>
            @endforeach
        </div>
        <div class="divide-y divide-[var(--line)] text-xs max-h-48 overflow-y-auto">
            @forelse(array_reverse($member->pt_history ?? []) as $pt)
                <div class="py-2 flex justify-between gap-2">
                    <span class="truncate"><strong>{{ $pt['action'] ?? '' }}</strong> {{ $pt['notes'] ?? '' }}</span>
                    <span class="text-muted flex-shrink-0">{{ isset($pt['date']) ? \Carbon\Carbon::parse($pt['date'])->format('d M') : '' }}</span>
                </div>
            @empty
                <p class="text-muted py-3 text-center">No PT logs yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

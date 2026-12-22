@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Growth Hub — BodyMaxxing')

@section('content')
<div class="space-y-6 rise">
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Retention &amp; Revenue</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Growth Hub</h1>
            <p class="text-sm text-muted mt-1">Automated win-back nudges, ₹99 Day-Pass redemption, dropship commissions &amp; trainer marketplace.</p>
        </div>
    </div>

    <!-- Top KPI Bento -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bento-orange p-4">
            <div class="text-[11px] font-bold uppercase opacity-85">At-Risk (7d+)</div>
            <div class="text-3xl font-black mt-1">{{ $atRisk->count() }}</div>
            <div class="text-xs opacity-85">Need win-back nudge</div>
        </div>
        <div class="bento-blue p-4">
            <div class="text-[11px] font-bold uppercase opacity-85">Expiring (7d)</div>
            <div class="text-3xl font-black mt-1">{{ $expiringSoon->count() }}</div>
            <div class="text-xs opacity-85">Send renewal reminder</div>
        </div>
        <div class="bento-lime p-4">
            <div class="text-[11px] font-bold uppercase opacity-80">Day Passes</div>
            <div class="text-3xl font-black mt-1">{{ $passes->count() }}</div>
            <div class="text-xs opacity-80">{{ $passes->where('status', 'active')->count() }} awaiting check-in</div>
        </div>
        <div class="card p-4">
            <div class="text-[11px] font-bold uppercase text-muted">Dropship Earned</div>
            <div class="text-3xl font-black mt-1 text-[var(--o)]">₹{{ number_format($commissionEarned) }}</div>
            <div class="text-xs text-muted">{{ $dropshipOrders->count() }} verified order(s)</div>
        </div>
    </div>

    <!-- Day Pass Settings & Redemption Terminal -->
    <div class="grid lg:grid-cols-2 gap-4">
        <form method="POST" action="{{ route('owner.growth.day-pass') }}" class="card p-5 space-y-4">
            @csrf
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-extrabold">BodyMaxxing Day Pass</h2>
                <span class="badge-lime text-[10px] px-2.5 py-0.5 rounded-full">15% Platform Fee</span>
            </div>
            <p class="text-xs text-muted">Free home users near your GPS pin can buy a 1-day trial pass right inside the app to try your gym.</p>
            <div class="grid sm:grid-cols-2 gap-3 items-end">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1">Day Pass Price (₹)</label>
                    <input type="number" name="day_pass_price" min="49" max="2000" value="{{ $owner->day_pass_price ?? 99 }}" class="input-gb">
                </div>
                <label class="flex items-center gap-2.5 h-[46px] px-4 rounded-2xl bg-[var(--soft)] border border-[var(--line)] cursor-pointer text-sm font-bold">
                    <input type="checkbox" name="day_pass_enabled" value="1" {{ ($owner->day_pass_enabled ?? true) ? 'checked' : '' }} class="w-4 h-4 accent-[#0663a8]">
                    Accept Day Passes
                </label>
            </div>
            <button type="submit" class="btn-primary w-full">Save Day Pass Setup</button>
        </form>

        <form method="POST" action="{{ route('owner.growth.redeem-pass') }}" class="card p-5 space-y-4">
            @csrf
            <h2 class="text-lg font-extrabold">Redeem Guest Pass</h2>
            <p class="text-xs text-muted">Enter the guest’s <span class="font-mono font-bold">DP-XXXXXX</span> code shown on their phone at reception.</p>
            <div class="flex gap-2">
                <input type="text" name="pass_code" required placeholder="DP-AB12CD" class="input-gb uppercase font-mono tracking-widest">
                <button type="submit" class="btn-primary px-5">Redeem</button>
            </div>
            <div class="space-y-2 max-h-40 overflow-y-auto">
                @forelse($passes->take(5) as $p)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-[var(--soft)] border border-[var(--line)]">
                        <div>
                            <span class="font-mono font-extrabold">{{ $p->pass_code }}</span>
                            <span class="text-muted ml-1">· {{ $p->member?->name ?? 'Guest' }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full {{ $p->status === 'redeemed' ? 'badge-green' : 'badge-amber' }}">{{ ucfirst($p->status) }}</span>
                    </div>
                @empty
                    <div class="text-xs text-muted text-center py-2">No Day Passes booked yet.</div>
                @endforelse
            </div>
        </form>
    </div>

    <!-- Automated WhatsApp Win-Back Engine -->
    <div class="card p-5 space-y-4">
        <div class="flex items-center justify-between gap-2 flex-wrap">
            <div>
                <h2 class="text-lg font-extrabold">Automated Win-Back Engine</h2>
                <p class="text-xs text-muted">1-tap WhatsApp nudges for silent / at-risk members (no check-in for 7+ days) &amp; expiring plans.</p>
            </div>
            <span class="badge-amber text-xs px-3 py-1 rounded-full">{{ $atRisk->count() }} At Risk</span>
        </div>

        <div class="grid md:grid-cols-2 gap-3">
            @forelse($atRisk->take(8) as $m)
                @php
                    $waDigits = preg_replace('/[^0-9]/', '', (string) $m->whatsapp_number);
                    $msg = "Hey {$m->name}! We missed you at {$owner->gym_name} this week 💪 Come crush a quick 30-min session today and keep your {$m->streak_current}-day streak alive!";
                    if ($owner->upi_id && $m->expiry_date && $m->expiry_date->lte(now()->addDays(7))) {
                        $msg .= " Your plan expires on {$m->expiry_date->format('d M')}. Renew anytime via UPI: {$owner->upi_id}";
                    }
                    $waUrl = "https://wa.me/{$waDigits}?text=" . urlencode($msg);
                @endphp
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="font-bold text-sm truncate">{{ $m->name }}</div>
                        <div class="text-xs text-muted">
                            Exp: {{ $m->expiry_date?->format('d M') ?? '—' }} · Streak: {{ $m->streak_current }}d
                        </div>
                    </div>
                    <div class="flex gap-1.5 flex-shrink-0">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-primary text-xs min-h-[36px] px-3 py-1.5">WhatsApp</a>
                        <form method="POST" action="{{ route('owner.growth.winback', $m) }}">
                            @csrf
                            <input type="hidden" name="kind" value="at_risk">
                            <input type="hidden" name="message" value="{{ $msg }}">
                            <button type="submit" class="btn-secondary text-xs min-h-[36px] px-2.5 py-1.5" title="Mark nudged">✓</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 text-sm text-muted text-center py-6">All members are active this week! 🎉</div>
            @endforelse
        </div>
    </div>

    <!-- Verified Trainers & Form-Check Inbox -->
    <div class="grid lg:grid-cols-2 gap-4">
        <form method="POST" action="{{ route('owner.growth.trainers.store') }}" class="card p-5 space-y-3">
            @csrf
            <h2 class="text-lg font-extrabold">Add Gym Trainer to Marketplace</h2>
            <div class="grid sm:grid-cols-2 gap-2.5">
                <input type="text" name="name" required placeholder="Coach Name" class="input-gb">
                <input type="text" name="specialty" required placeholder="Specialty (e.g. Fat Loss)" class="input-gb">
                <input type="number" name="monthly_price" required placeholder="Monthly Coaching ₹" class="input-gb" value="1999">
                <input type="number" name="form_check_price" required placeholder="Form Check ₹" class="input-gb" value="199">
                <input type="text" name="certification" placeholder="Certification (ACE/CSCS)" class="input-gb">
                <input type="text" name="whatsapp" placeholder="WhatsApp (+91...)" class="input-gb">
            </div>
            <textarea name="bio" rows="2" placeholder="Short bio & transformations…" class="input-gb"></textarea>
            <button type="submit" class="btn-primary w-full">Publish Verified Coach</button>
        </form>

        <div class="card p-5 space-y-3">
            <h2 class="text-lg font-extrabold">Coaching &amp; Form-Check Requests</h2>
            @forelse($bookings as $b)
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold">{{ $b->member?->name }} → {{ $b->trainer?->name }}</span>
                        <span class="font-mono font-bold text-[var(--o)]">{{ $b->booking_code }}</span>
                    </div>
                    <div class="text-xs text-muted">{{ ucfirst(str_replace('_', ' ', $b->type)) }} · ₹{{ number_format($b->amount) }} · {{ $b->goal_note }}</div>
                    @if($b->video_url)
                        <a href="{{ $b->video_url }}" target="_blank" rel="noopener" class="text-xs font-bold text-[var(--o)] underline">Watch Lift Clip →</a>
                    @endif
                    <form method="POST" action="{{ route('owner.growth.bookings.reply', $b) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="coach_feedback" value="{{ $b->coach_feedback }}" placeholder="Send feedback cue…" class="input-gb text-xs min-h-[38px]">
                        <button type="submit" class="btn-primary text-xs min-h-[38px] px-3">Send</button>
                    </form>
                </div>
            @empty
                <div class="text-xs text-muted text-center py-6">No coaching requests yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('layouts.app', ['portal' => 'member'])
@section('title', 'My Arena — BodyMaxxing')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <div class="text-xs text-[var(--o)] font-bold uppercase tracking-wider mb-1">{{ $gym?->gym_name ?? 'BodyMaxxing' }}</div>
        <h1 class="text-3xl font-extrabold">Hey, {{ $member->name }}</h1>
        <p class="text-sm text-muted mt-1">
            Membership expires <strong class="text-ink">{{ $member->expiry_date?->format('d M Y') }}</strong>
            • Referral Code: <code class="text-[var(--o)]">{{ $member->referral_code }}</code>
            <button type="button" onclick="copyText('{{ $member->referral_code }}', this)" class="text-xs underline text-muted ml-1">Copy</button>
        </p>
    </div>
    <a href="{{ route('member.checkin') }}" class="btn-primary">{{ $checkedInToday ? 'Checked In Today ✓' : 'Check In Now' }}</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="text-xs text-muted uppercase">Status</div>
        <div class="text-xl font-extrabold mt-2 {{ $member->isActive() ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">{{ $member->isActive() ? 'Active' : 'Expired' }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted uppercase">Current Streak</div>
        <div class="text-2xl font-extrabold mt-2 text-[var(--o)]">{{ $member->streak_current }} 🔥</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted uppercase">Best Streak</div>
        <div class="text-2xl font-extrabold mt-2">{{ $member->streak_max }} days</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted uppercase">PT Sessions Left</div>
        <div class="text-2xl font-extrabold mt-2">{{ $member->pt_balance }}</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-lg">Live Gym Crowd (Last 90 min)</h2>
            <span class="text-xs px-2.5 py-1 rounded-full badge-lime font-bold">{{ $activeCount }} training now</span>
        </div>
        @if($socialFeed->count())
            <div class="flex flex-wrap gap-2">
                @foreach($socialFeed as $name)
                    <span class="px-3 py-1.5 rounded-full bg-highlight text-sm">{{ $name }}</span>
                @endforeach
            </div>
        @else
            <p class="text-sm text-muted">Be the first visible member to check in right now!</p>
        @endif

        <form method="POST" action="{{ route('member.ghost-mode') }}" class="pt-4 border-t border-[var(--line)] flex items-center justify-between">
            <div>
                <div class="font-semibold text-sm">Ghost Mode</div>
                <div class="text-xs text-muted">Hide your name from the live gym social feed.</div>
            </div>
            <button type="submit" class="btn-secondary text-xs py-2 px-4">{{ $member->ghost_mode ? 'On — Disable' : 'Off — Enable' }}</button>
        </form>
    </div>

    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Your Personal Records</h2>
        <div class="grid grid-cols-3 gap-3 mb-4">
            @foreach(['Bench Press', 'Squat', 'Deadlift'] as $ex)
                @php $pr = collect($member->prs ?? [])->firstWhere('exercise', $ex); @endphp
                <div class="bg-[var(--soft)] border border-[var(--line)] rounded-xl p-4 text-center">
                    <div class="text-xs text-muted">{{ $ex }}</div>
                    <div class="text-xl font-extrabold text-[var(--o)] mt-1">{{ $pr ? $pr['weight'].' kg' : '—' }}</div>
                </div>
            @endforeach
        </div>
        <a href="{{ route('member.prs') }}" class="btn-secondary w-full text-sm">Update My PRs</a>
    </div>
</div>
@endsection

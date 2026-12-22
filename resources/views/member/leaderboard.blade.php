@extends('layouts.app', ['portal' => 'member'])
@section('title', 'Leaderboard — BodyMaxxing')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-extrabold mb-2">Monthly Leaderboard</h1>
    <p class="text-sm text-muted mb-6">Top check-ins for <strong class="text-[var(--o)]">{{ $monthLabel }}</strong></p>

    <div class="card divide-y divide-[var(--line)]">
        @forelse($leaderboard as $index => $entry)
            <div class="p-4 flex items-center justify-between {{ $entry['member_id'] === $member->id ? 'bg-primary/10' : '' }}">
                <div class="flex items-center gap-4">
                    <div class="w-9 h-9 rounded-full {{ $index === 0 ? 'bg-primary text-bg' : 'bg-highlight text-ink' }} font-extrabold flex items-center justify-center">
                        {{ $index + 1 }}
                    </div>
                    <div class="font-bold">
                        {{ $entry['name'] }}
                        @if($entry['member_id'] === $member->id)
                            <span class="text-xs text-[var(--o)] ml-1">(You)</span>
                        @endif
                    </div>
                </div>
                <div class="font-extrabold text-[var(--o)]">{{ $entry['count'] }} check-in{{ $entry['count'] === 1 ? '' : 's' }}</div>
            </div>
        @empty
            <div class="p-10 text-center text-muted">No check-ins recorded this month yet.</div>
        @endforelse
    </div>
</div>
@endsection

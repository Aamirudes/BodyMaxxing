@extends('layouts.app', ['portal' => 'admin'])
@section('title', $title.' — BodyMaxxing Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold">{{ $title }}</h1>
    <p class="text-sm text-muted mt-1">{{ $owners->count() }} gym owner(s) found.</p>
</div>

<div class="grid gap-4">
    @forelse($owners as $owner)
        <div class="card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-bold text-lg">{{ $owner->gym_name }}</h2>
                    @if($owner->is_free_trial)
                        <span class="text-xs px-2.5 py-0.5 rounded-full badge-lime">Trial: {{ $owner->applied_admin_code }}</span>
                    @endif
                    @if($owner->is_locked)
                        <span class="text-xs px-2.5 py-0.5 rounded-full badge-red">Locked</span>
                    @elseif($owner->status === 'approved')
                        <span class="text-xs px-2.5 py-0.5 rounded-full badge-green">Active</span>
                    @else
                        <span class="text-xs px-2.5 py-0.5 rounded-full badge-amber">Pending</span>
                    @endif
                </div>
                <div class="text-sm text-muted">{{ $owner->owner_name }} • {{ $owner->mobile }} {{ $owner->email ? '• '.$owner->email : '' }}</div>
                <div class="text-xs text-muted flex flex-wrap gap-4">
                    @if($owner->expiry_date)
                        <span>Expiry: <strong class="text-ink">{{ $owner->expiry_date->format('d M Y') }}</strong></span>
                    @endif
                    @if(isset($owner->members_count))
                        <span>Members: <strong class="text-ink">{{ $owner->members_count }}</strong></span>
                    @endif
                    @if($owner->successful_owner_referrals > 0)
                        <span>Referrals: <strong class="text-[var(--o)]">{{ $owner->successful_owner_referrals }} ({{ $owner->referralDiscountPercent() }}% off)</strong></span>
                    @endif
                    @if($owner->payment_proof_url)
                        <a href="{{ url($owner->payment_proof_url) }}" target="_blank" class="text-[var(--o)] underline">View Payment Proof</a>
                    @endif
                    @if($owner->identity_proof_url)
                        <a href="{{ url($owner->identity_proof_url) }}" target="_blank" class="text-[var(--o)] underline">View ID Proof</a>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($mode === 'pending')
                    <form method="POST" action="{{ route('admin.owners.approve', $owner) }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn-primary text-sm py-2 px-4">Approve (+30d)</button>
                    </form>
                    <form method="POST" action="{{ route('admin.owners.approve', $owner) }}">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="btn-danger text-sm py-2 px-4">Reject</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.owners.toggle-lock', $owner) }}">
                        @csrf
                        <button type="submit" class="{{ $owner->is_locked ? 'btn-primary' : 'btn-secondary' }} text-sm py-2 px-4">
                            {{ $owner->is_locked ? 'Unlock' : 'Lock' }}
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('admin.owners.delete', $owner) }}" onsubmit="return confirm('Permanently delete {{ $owner->gym_name }} and all its members?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger text-sm py-2 px-3">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card p-10 text-center text-muted">No gym owners in this list.</div>
    @endforelse
</div>
@endsection

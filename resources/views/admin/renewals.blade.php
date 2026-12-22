@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Pending Renewals — BodyMaxxing Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-extrabold">Pending Renewals</h1>
    <p class="text-sm text-muted mt-1">Verify payment screenshots and approve to add 30 days and unlock the gym.</p>
</div>

<div class="grid gap-4">
    @forelse($owners as $owner)
        <div class="card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="font-bold text-lg">{{ $owner->gym_name }}</div>
                <div class="text-sm text-muted">{{ $owner->owner_name }} • {{ $owner->mobile }}</div>
                <div class="text-xs text-muted flex flex-wrap gap-4">
                    <span>Expected Fee: <strong class="text-[var(--o)]">₹{{ $owner->renewal_expected_fee ?? 0 }}</strong></span>
                    <span>Requested: {{ $owner->renewal_requested_at?->diffForHumans() }}</span>
                    @if($owner->renewal_payment_proof_url)
                        <a href="{{ url($owner->renewal_payment_proof_url) }}" target="_blank" class="text-[var(--o)] underline">View Renewal Proof</a>
                    @endif
                </div>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('admin.owners.renewal', $owner) }}">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="btn-primary text-sm py-2 px-4">Approve (+30d)</button>
                </form>
                <form method="POST" action="{{ route('admin.owners.renewal', $owner) }}">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn-danger text-sm py-2 px-4">Reject</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card p-10 text-center text-muted">No pending renewal requests.</div>
    @endforelse
</div>
@endsection

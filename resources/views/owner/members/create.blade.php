@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Add Member — BodyMaxxing')

@section('content')
<div class="max-w-xl">
    <a href="{{ route('owner.members.index') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back to Members</a>
    <h1 class="text-3xl font-extrabold mt-3 mb-6">Add New Member</h1>

    <form method="POST" action="{{ route('owner.members.store') }}" class="card p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-muted mb-1.5">Full Name *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="input-gb" placeholder="Rahul Sharma">
        </div>
        <div>
            <label class="block text-sm text-muted mb-1.5">WhatsApp Number (+91...) *</label>
            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', '+91') }}" required class="input-gb" placeholder="+919876543210">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-muted mb-1.5">Duration (Months)</label>
                <input type="number" name="duration_months" value="{{ old('duration_months', 1) }}" min="1" max="36" class="input-gb">
            </div>
            <div>
                <label class="block text-sm text-muted mb-1.5">Fee Paid (₹) *</label>
                <input type="number" name="fee_paid" value="{{ old('fee_paid', 0) }}" min="0" step="0.01" required class="input-gb">
            </div>
        </div>
        <div>
            <label class="block text-sm text-muted mb-1.5">Or Exact Expiry Date (Optional — overrides duration)</label>
            <input type="date" name="exact_expiry_date" value="{{ old('exact_expiry_date') }}" class="input-gb">
        </div>
        <div>
            <label class="block text-sm text-muted mb-1.5">Member Referral Code (Optional — grants referrer +15 days)</label>
            <input type="text" name="applied_referral_code" value="{{ old('applied_referral_code') }}" class="input-gb uppercase" placeholder="MEM-XXXXXXXX">
        </div>
        <button type="submit" class="btn-primary w-full py-3 mt-2">Add Member & Generate Token</button>
    </form>
</div>
@endsection

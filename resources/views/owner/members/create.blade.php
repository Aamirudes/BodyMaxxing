@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Add Member — BodyMaxxing')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('owner.members.index') }}" class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-[var(--o)] mb-3">← Back to Members</a>
    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Add New Member</h1>
    <p class="text-sm text-muted mt-1 mb-6">A unique 8-character login token is generated automatically for the Member Arena PWA.</p>

    <form method="POST" action="{{ route('owner.members.store') }}" class="card p-5 sm:p-6 space-y-5">
        @csrf
        <div class="space-y-4">
            <div class="text-[11px] font-bold uppercase tracking-widest text-muted">Member Details</div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-gb" placeholder="Rahul Sharma">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">WhatsApp Number (+91...) *</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', '+91') }}" required class="input-gb font-mono" placeholder="+919876543210">
            </div>
        </div>

        <div class="pt-4 border-t border-[var(--line)] space-y-4">
            <div class="text-[11px] font-bold uppercase tracking-widest text-muted">Plan &amp; Fee</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Duration (Months)</label>
                    <input type="number" name="duration_months" value="{{ old('duration_months', 1) }}" min="1" max="36" class="input-gb">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Fee Paid (₹) *</label>
                    <input type="number" name="fee_paid" value="{{ old('fee_paid', 0) }}" min="0" step="0.01" required class="input-gb">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Exact Expiry Date <span class="opacity-70">(optional — overrides duration)</span></label>
                <input type="date" name="exact_expiry_date" value="{{ old('exact_expiry_date') }}" class="input-gb">
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Member Referral Code <span class="opacity-70">(optional — +15 days to referrer)</span></label>
                <input type="text" name="applied_referral_code" value="{{ old('applied_referral_code') }}" class="input-gb uppercase font-mono" placeholder="MEM-XXXXXXXX">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3">Add Member &amp; Generate Token</button>
    </form>
</div>
@endsection

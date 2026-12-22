@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Renew Subscription — BodyMaxxing')

@section('content')
<div class="max-w-2xl mx-auto">
    @if($owner->is_locked)
        <div class="mb-5 rounded-2xl border border-red-500/35 bg-red-500/10 text-red-700 dark:text-red-200 px-4 py-3.5 text-sm flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <div><strong>Account Locked:</strong> Your subscription expired{{ $owner->expiry_date ? ' on '.$owner->expiry_date->format('d M Y') : '' }}. Submit a renewal payment below to unlock your gym.</div>
        </div>
    @endif

    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Renew Subscription</h1>
        <p class="text-sm text-muted mt-1">Pay using the QR code or UPI link below, then upload your payment screenshot.</p>
    </div>

    @if($owner->renewal_pending)
        <div class="card p-6 sm:p-8 text-center space-y-4">
            <div class="w-14 h-14 mx-auto rounded-2xl badge-amber flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-bold">Renewal Request Pending</h2>
                <p class="text-sm text-muted mt-1.5 max-w-md mx-auto">
                    Your payment proof for <strong class="text-[var(--o)]">₹{{ $owner->renewal_expected_fee }}</strong> was submitted {{ $owner->renewal_requested_at?->diffForHumans() }}. Please wait for admin approval.
                </p>
            </div>
            @if($owner->renewal_payment_proof_url)
                <a href="{{ url($owner->renewal_payment_proof_url) }}" target="_blank" class="btn-secondary w-full sm:w-auto text-sm">View Submitted Proof</a>
            @endif
        </div>
    @else
        <div class="card p-5 sm:p-6 space-y-5">
            @if($discount > 0)
                <div class="p-3.5 rounded-xl badge-green text-sm flex flex-wrap items-center gap-x-2 gap-y-1">
                    <strong>Referral Discount Applied:</strong>
                    <span>Base <span class="line-through opacity-75">₹{{ $baseFee }}</span> · {{ $discount }}% off · Pay <strong>₹{{ $finalFee }}</strong></span>
                </div>
            @endif

            <div class="bg-[var(--soft)] border border-[var(--line)] rounded-2xl p-5 flex flex-col sm:flex-row items-center gap-5">
                @if($settings->qrPublicUrl())
                    <div class="w-44 h-44 bg-white rounded-xl p-2.5 border border-[var(--line)] shadow-sm flex-shrink-0">
                        <img src="{{ $settings->qrPublicUrl() }}" alt="Admin UPI QR" class="w-full h-full object-contain">
                    </div>
                @endif
                <div class="space-y-3 text-center sm:text-left w-full">
                    <div>
                        <div class="text-xs font-medium uppercase tracking-wider text-muted">Amount Payable</div>
                        <div class="text-4xl font-extrabold text-[var(--o)] tracking-tight mt-0.5">₹{{ $finalFee }}</div>
                    </div>
                    @if($settings->admin_upi_id)
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-xs">
                            <span class="text-muted">UPI:</span>
                            <span class="font-mono font-semibold">{{ $settings->admin_upi_id }}</span>
                            <button type="button" onclick="copyText('{{ $settings->admin_upi_id }}', this)" class="font-bold text-[var(--o)] hover:underline">Copy</button>
                        </div>
                    @endif
                    @if($upiLink)
                        <div>
                            <a href="{{ $upiLink }}" class="btn-primary w-full sm:w-auto px-5">Pay ₹{{ $finalFee }} via UPI App</a>
                        </div>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('owner.renew.submit') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Upload Payment Screenshot *</label>
                    <input type="file" name="payment_proof" required accept="image/*,.pdf" class="input-gb text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[var(--soft)] file:text-[var(--ink)] file:font-semibold file:text-xs">
                </div>
                <button type="submit" class="btn-primary w-full">Submit Renewal Proof</button>
            </form>
        </div>
    @endif
</div>
@endsection

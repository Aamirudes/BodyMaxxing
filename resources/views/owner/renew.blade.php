@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Renew Subscription — BodyMaxxing')

@section('content')
<div class="max-w-2xl">
    @if($owner->is_locked)
        <div class="mb-6 rounded-xl border border-red-500/40 bg-red-500/15 text-red-700 dark:text-red-200 px-4 py-3 text-sm">
            <strong>Account Locked:</strong> Your subscription expired{{ $owner->expiry_date ? ' on '.$owner->expiry_date->format('d M Y') : '' }}. Submit a renewal payment below to unlock your gym.
        </div>
    @endif

    <h1 class="text-3xl font-extrabold mb-2">Renew Subscription</h1>
    <p class="text-sm text-muted mb-8">Pay using the QR code or UPI link below, then upload your payment screenshot.</p>

    @if($owner->renewal_pending)
        <div class="card p-8 text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-2xl badge-amber flex items-center justify-center text-2xl font-bold">⏳</div>
            <h2 class="text-xl font-bold">Renewal Request Pending</h2>
            <p class="text-sm text-muted">Your payment proof for <strong class="text-[var(--o)]">₹{{ $owner->renewal_expected_fee }}</strong> was submitted {{ $owner->renewal_requested_at?->diffForHumans() }}. Please wait for admin approval.</p>
            @if($owner->renewal_payment_proof_url)
                <a href="{{ url($owner->renewal_payment_proof_url) }}" target="_blank" class="btn-secondary text-sm">View Submitted Proof</a>
            @endif
        </div>
    @else
        <div class="card p-6 space-y-6">
            @if($discount > 0)
                <div class="p-4 rounded-xl badge-green text-sm">
                    <strong>Referral Discount Earned!</strong> Base fee: <span class="line-through">₹{{ $baseFee }}</span> • Discount: <strong>{{ $discount }}%</strong> • You pay: <strong class="text-ink text-lg">₹{{ $finalFee }}</strong>
                </div>
            @endif

            <div class="bg-[var(--soft)] border border-[var(--line)] rounded-xl p-5 flex flex-col sm:flex-row items-center gap-6">
                @if($settings->qrPublicUrl())
                    <div class="w-48 h-48 bg-white rounded-xl p-2 flex-shrink-0">
                        <img src="{{ $settings->qrPublicUrl() }}" alt="Admin UPI QR" class="w-full h-full object-contain">
                    </div>
                @endif
                <div class="space-y-3 text-center sm:text-left">
                    <div class="text-sm text-muted">Amount Payable</div>
                    <div class="text-4xl font-extrabold text-[var(--o)]">₹{{ $finalFee }}</div>
                    @if($settings->admin_upi_id)
                        <div class="text-sm">
                            <span class="text-muted">UPI ID:</span>
                            <span class="font-mono font-semibold">{{ $settings->admin_upi_id }}</span>
                            <button type="button" onclick="copyText('{{ $settings->admin_upi_id }}', this)" class="ml-2 text-xs text-[var(--o)] underline">Copy</button>
                        </div>
                    @endif
                    @if($upiLink)
                        <a href="{{ $upiLink }}" class="btn-primary text-sm py-2.5 px-5">Pay ₹{{ $finalFee }} via UPI App</a>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('owner.renew.submit') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm text-muted mb-1.5">Upload Payment Screenshot *</label>
                    <input type="file" name="payment_proof" required accept="image/*,.pdf" class="input-gb text-sm">
                </div>
                <button type="submit" class="btn-primary w-full py-3">Submit Renewal Proof</button>
            </form>
        </div>
    @endif
</div>
@endsection

@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Register Your Gym — BodyMaxxing')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <a href="{{ route('home') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back to Home</a>

    <div class="mt-4 mb-8">
        <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">Gym Registration</span>
        <h1 class="text-3xl font-extrabold">Register Your Gym</h1>
        <p class="text-sm text-muted mt-1">Subscription fee: <strong class="text-[var(--o)]">₹{{ $settings->monthly_fee }}/month</strong> (or enter a free-trial Admin Code).</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card p-6 space-y-4">
            <h2 class="font-bold text-lg">Gym & Owner Details</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-muted mb-1.5">Gym Name *</label>
                    <input type="text" name="gym_name" value="{{ old('gym_name') }}" required class="input-gb" placeholder="Iron Temple Fitness">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Owner Name *</label>
                    <input type="text" name="owner_name" value="{{ old('owner_name') }}" required class="input-gb" placeholder="Full Name">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Mobile Number (+91) *</label>
                    <input type="text" name="mobile" value="{{ old('mobile', '+91') }}" required class="input-gb" placeholder="+919876543210">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Email (for OTP password reset)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input-gb" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Password *</label>
                    <input type="password" name="password" required class="input-gb" placeholder="Min 6 characters">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required class="input-gb" placeholder="Repeat password">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm text-muted mb-1.5">Owner Referral Code (Optional)</label>
                    <input type="text" name="owner_referral_code" value="{{ old('owner_referral_code') }}" class="input-gb uppercase" placeholder="OWNER-XXXXXXXX">
                </div>
            </div>
        </div>

        <div class="card p-6 space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-bold text-lg">Payment or Free Trial Code</h2>
            </div>

            <div>
                <label class="block text-sm text-muted mb-1.5">Have an Admin Free Trial Code? (Optional)</label>
                <div class="flex gap-2">
                    <input type="text" id="admin_code" name="admin_code" value="{{ old('admin_code') }}" class="input-gb uppercase" placeholder="TRIAL-XXXXXX">
                    <button type="button" id="check-code-btn" class="btn-secondary whitespace-nowrap">Validate</button>
                </div>
                <p id="code-status" class="text-xs mt-1.5 text-muted"></p>
            </div>

            <div id="payment-section" class="pt-4 border-t border-[var(--line)] space-y-5">
                <div class="bg-[var(--soft)] border border-[var(--line)] rounded-xl p-5 flex flex-col sm:flex-row items-center gap-6">
                    @if($settings->qrPublicUrl())
                        <div class="w-44 h-44 bg-white rounded-xl p-2 flex-shrink-0">
                            <img src="{{ $settings->qrPublicUrl() }}" alt="Payment QR" class="w-full h-full object-contain">
                        </div>
                    @endif
                    <div class="space-y-2.5 text-center sm:text-left">
                        <div class="text-sm text-muted">Pay subscription amount:</div>
                        <div class="text-3xl font-extrabold text-[var(--o)]">₹{{ $settings->monthly_fee }}</div>
                        @if($settings->admin_upi_id)
                            <div class="text-sm">
                                <span class="text-muted">UPI ID:</span>
                                <span class="font-mono font-semibold text-ink">{{ $settings->admin_upi_id }}</span>
                                <button type="button" onclick="copyText('{{ $settings->admin_upi_id }}', this)" class="ml-2 text-xs text-[var(--o)] underline">Copy</button>
                            </div>
                        @endif
                        @if($upiLink)
                            <a href="{{ $upiLink }}" class="btn-primary text-sm py-2 px-4 mt-1">Pay ₹{{ $settings->monthly_fee }} via UPI App</a>
                        @endif
                        <p class="text-xs text-muted">After paying, upload your payment screenshot and ID proof below.</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-muted mb-1.5">Payment Screenshot *</label>
                        <input type="file" name="payment_proof" accept="image/*,.pdf" class="input-gb text-sm">
                    </div>
                    <div>
                        <label class="block text-sm text-muted mb-1.5">Identity Proof *</label>
                        <input type="file" name="identity_proof" accept="image/*,.pdf" class="input-gb text-sm">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3.5 text-base">Submit Registration</button>
        <p class="text-center text-sm text-muted">Already approved? <a href="{{ route('login') }}" class="text-[var(--o)] font-semibold hover:underline">Sign In</a></p>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('check-code-btn').addEventListener('click', async () => {
    const code = document.getElementById('admin_code').value.trim().toUpperCase();
    const statusEl = document.getElementById('code-status');
    const paymentSection = document.getElementById('payment-section');
    if (!code) {
        statusEl.textContent = 'Enter a code to validate.';
        statusEl.className = 'text-xs mt-1.5 text-muted';
        paymentSection.classList.remove('hidden');
        return;
    }
    const res = await fetch('/api/auth/validate-admin-code', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ code })
    });
    const data = await res.json();
    statusEl.textContent = data.message;
    if (data.valid) {
        statusEl.className = 'text-xs mt-1.5 text-emerald-600 dark:text-emerald-400 font-semibold';
        paymentSection.classList.add('hidden');
    } else {
        statusEl.className = 'text-xs mt-1.5 text-red-600 dark:text-red-400';
        paymentSection.classList.remove('hidden');
    }
});
</script>
@endpush

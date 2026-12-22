@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Register Your Gym — BodyMaxxing')
@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="max-w-lg mx-auto px-4 py-8 sm:py-12">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-muted hover:text-[var(--o)] transition">&larr; Back to Home</a>
        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime">₹{{ $settings->monthly_fee }}/mo</span>
    </div>

    <!-- Step Progress Header -->
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Setup Your Gym</h1>
        <p class="text-xs sm:text-sm text-muted mt-1" id="wiz-sub">Step 1 of 3 — Tell us about your gym</p>

        <div class="grid grid-cols-3 gap-2 mt-4">
            <div class="h-1.5 rounded-full transition-all" id="prog-1" style="background:var(--o)"></div>
            <div class="h-1.5 rounded-full transition-all bg-[var(--line)]" id="prog-2"></div>
            <div class="h-1.5 rounded-full transition-all bg-[var(--line)]" id="prog-3"></div>
        </div>
    </div>

    <form id="reg-form" method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data">
        @csrf

        <!-- STEP 1: Gym & Owner Details -->
        <div id="step-1" class="card p-5 sm:p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Gym Name *</label>
                <input id="f-gym" type="text" name="gym_name" value="{{ old('gym_name') }}" required class="input-gb" placeholder="Iron Temple Fitness">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Owner Name *</label>
                <input id="f-owner" type="text" name="owner_name" value="{{ old('owner_name') }}" required class="input-gb" placeholder="Your full name">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Mobile Number (10 digits) *</label>
                <input id="f-mobile" type="tel" name="mobile" value="{{ old('mobile') }}" required class="input-gb" placeholder="9876543210" inputmode="tel">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Email Address (for instant OTP) *</label>
                <input id="f-email" type="email" name="email" value="{{ old('email') }}" required class="input-gb" placeholder="you@example.com">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1">Password *</label>
                <div class="relative">
                    <input id="f-pass" type="password" name="password" required minlength="6" class="input-gb pr-12" placeholder="Min 6 characters">
                    <button type="button" onclick="toggleRegPass()" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg flex items-center justify-center text-muted hover:text-ink" aria-label="Show or hide password">
                        <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg id="eye-off" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    </button>
                </div>
            </div>

            <p id="s1-err" class="hidden text-xs text-red-600 dark:text-red-400 font-semibold"></p>

            <button type="button" id="btn-to-s2" onclick="goStep2()" class="btn-primary w-full py-3.5">Continue to Verify Email →</button>
        </div>

        <!-- STEP 2: Real-Time Email OTP Verification -->
        <div id="step-2" class="hidden card p-5 sm:p-6 space-y-4">
            <div class="text-center space-y-1">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[var(--o)]/15 text-[var(--o)] flex items-center justify-center font-bold text-xl mb-2">✉</div>
                <h2 class="font-extrabold text-lg">Verify Your Email</h2>
                <p class="text-xs text-muted">We'll verify <strong id="otp-email-label" class="text-[var(--ink)]"></strong> in real time.</p>
            </div>

            <div class="flex gap-2">
                <input id="f-otp" type="text" inputmode="numeric" maxlength="6" class="input-gb text-center font-mono text-xl font-extrabold tracking-[0.35em]" placeholder="000000">
            </div>

            <p id="otp-status" class="text-xs text-center font-semibold text-muted"></p>

            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" id="btn-resend-otp" onclick="sendOtp()" class="btn-secondary w-full text-xs">Send / Resend OTP</button>
                <button type="button" id="btn-verify-otp" onclick="verifyOtp()" class="btn-primary w-full text-xs">Verify OTP</button>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-[var(--line)]">
                <button type="button" onclick="showStep(1)" class="text-xs font-semibold text-muted hover:text-[var(--ink)]">← Edit Details</button>
                <button type="button" id="btn-to-s3" onclick="showStep(3)" class="hidden text-xs font-extrabold text-[var(--o)] hover:underline">Continue to Payment →</button>
            </div>
        </div>

        <!-- STEP 3: Easy 1-Click Payment & Submit (No Identity Proof!) -->
        <div id="step-3" class="hidden card p-5 sm:p-6 space-y-5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-extrabold text-lg">Activate Your Gym</h2>
                <span class="badge-green text-[11px] px-2.5 py-0.5 rounded-full">✓ Email Verified</span>
            </div>

            <div id="payment-section" class="space-y-4">
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-5 text-center space-y-3">
                    <div class="text-xs font-semibold uppercase tracking-wider text-muted">Monthly Plan</div>
                    <div class="text-4xl font-extrabold text-[var(--o)]">₹{{ $settings->monthly_fee }}</div>
                    @if($upiLink)
                        <a href="{{ $upiLink }}" class="btn-primary w-full py-3.5 text-sm">Pay ₹{{ $settings->monthly_fee }} via UPI App →</a>
                    @endif
                    <p class="text-[11px] text-muted">Tap to open your UPI app, pay directly, then return here and upload the screenshot.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-muted mb-1.5">Upload Payment Screenshot *</label>
                    <input type="file" name="payment_proof" accept="image/*,.pdf" class="input-gb text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[var(--soft)] file:text-[var(--ink)] file:font-semibold file:text-xs">
                </div>
            </div>

            <!-- Optional Trial Code -->
            <div class="pt-3 border-t border-[var(--line)]">
                <label class="block text-xs font-semibold text-muted mb-1.5">Have a Free Trial Code? (Optional)</label>
                <div class="flex gap-2">
                    <input type="text" id="admin_code" name="admin_code" value="{{ old('admin_code') }}" class="input-gb uppercase text-sm" placeholder="TRIAL-XXXXXX">
                    <button type="button" id="check-code-btn" class="btn-secondary whitespace-nowrap text-xs px-4">Apply</button>
                </div>
                <p id="code-status" class="text-xs mt-1.5 text-muted"></p>
            </div>

            <div class="flex gap-2.5">
                <button type="button" onclick="showStep(2)" class="btn-secondary px-4">←</button>
                <button type="submit" class="btn-primary flex-1 py-3.5 text-base">Submit Registration</button>
            </div>
        </div>
    </form>

    <p class="text-center text-sm text-muted mt-6">Already approved? <a href="{{ route('login') }}" class="text-[var(--o)] font-semibold hover:underline">Sign In</a></p>
</div>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name=csrf-token]').content;
let emailVerified = false;
let currentEmail = '';

function toggleRegPass() {
    const inp = document.getElementById('f-pass');
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    document.getElementById('eye-open').classList.toggle('hidden', show);
    document.getElementById('eye-off').classList.toggle('hidden', !show);
}

function showStep(n) {
    [1, 2, 3].forEach(i => {
        document.getElementById('step-' + i).classList.toggle('hidden', i !== n);
        document.getElementById('prog-' + i).style.background = i <= n ? 'var(--o)' : 'var(--line)';
    });
    const labels = {
        1: 'Step 1 of 3 — Tell us about your gym',
        2: 'Step 2 of 3 — Verify your email in real time',
        3: 'Step 3 of 3 — Complete payment & launch',
    };
    document.getElementById('wiz-sub').textContent = labels[n];
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function goStep2() {
    const gym = document.getElementById('f-gym').value.trim();
    const owner = document.getElementById('f-owner').value.trim();
    const mobile = document.getElementById('f-mobile').value.replace(/\D+/g, '');
    const email = document.getElementById('f-email').value.trim().toLowerCase();
    const pass = document.getElementById('f-pass').value;
    const err = document.getElementById('s1-err');

    if (!gym || !owner || mobile.length < 10 || !email.includes('@') || pass.length < 6) {
        err.textContent = 'Please fill all fields (valid 10-digit mobile, email, and min 6-char password).';
        err.classList.remove('hidden');
        return;
    }
    err.classList.add('hidden');
    document.getElementById('otp-email-label').textContent = email;

    const changed = email !== currentEmail;
    currentEmail = email;
    showStep(2);
    if (changed && !emailVerified) {
        await sendOtp();
    }
}

async function sendOtp() {
    const st = document.getElementById('otp-status');
    const btn = document.getElementById('btn-resend-otp');
    btn.disabled = true;
    st.textContent = 'Sending 6-digit OTP…';
    st.className = 'text-xs text-center font-semibold text-muted';
    try {
        const res = await fetch('/register/send-otp', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ email: currentEmail })
        });
        const data = await res.json();
        st.textContent = data.message || (res.ok ? 'OTP sent!' : 'Could not send OTP.');
        st.className = res.ok
            ? 'text-xs text-center font-semibold text-emerald-600 dark:text-emerald-400'
            : 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    } catch (e) {
        st.textContent = 'Network error sending OTP.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    }
    btn.disabled = false;
}

async function verifyOtp() {
    const otp = document.getElementById('f-otp').value.replace(/\D+/g, '');
    const st = document.getElementById('otp-status');
    if (otp.length !== 6) {
        st.textContent = 'Enter the 6-digit OTP from your email.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
        return;
    }
    st.textContent = 'Verifying…';
    const res = await fetch('/register/verify-otp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({ email: currentEmail, otp })
    });
    const data = await res.json();
    if (res.ok && data.verified) {
        emailVerified = true;
        st.textContent = '✓ Email verified! Opening payment…';
        st.className = 'text-xs text-center font-semibold text-emerald-600 dark:text-emerald-400';
        document.getElementById('btn-to-s3').classList.remove('hidden');
        setTimeout(() => showStep(3), 500);
    } else {
        st.textContent = data.message || 'Invalid OTP.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    }
}

document.getElementById('check-code-btn').addEventListener('click', async () => {
    const code = document.getElementById('admin_code').value.trim().toUpperCase();
    const statusEl = document.getElementById('code-status');
    const paymentSection = document.getElementById('payment-section');
    if (!code) {
        statusEl.textContent = 'Enter a code to apply.';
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

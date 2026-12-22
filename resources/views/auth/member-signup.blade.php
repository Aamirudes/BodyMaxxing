@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Free Home Workout Sign Up — BodyMaxxing')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-6 sm:p-7">
        <a href="{{ route('member.login') }}" class="text-sm font-semibold text-muted hover:text-[var(--o)]">&larr; Back to Login</a>

        <!-- Progress bar -->
        <div class="flex gap-2 mt-4 mb-4">
            <div id="ms-prog-1" class="h-1.5 flex-1 rounded-full" style="background:var(--o)"></div>
            <div id="ms-prog-2" class="h-1.5 flex-1 rounded-full" style="background:var(--line)"></div>
        </div>

        <div class="mb-5">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">100% Free Forever</span>
            <h1 class="text-2xl font-extrabold">Start Home Workout</h1>
            <p id="ms-sub" class="text-sm text-muted mt-1">Step 1 of 2 — Create your free account with email OTP verification.</p>
        </div>

        <form id="ms-form" method="POST" action="{{ route('member.signup.post') }}" class="space-y-4">
            @csrf

            <!-- Step 1: Account Details -->
            <div id="ms-step-1" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1.5">Your Name *</label>
                    <input id="ms-name" type="text" name="name" value="{{ old('name') }}" required class="input-gb" placeholder="Full Name">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1.5">Email Address * <span class="text-[11px] font-normal">(OTP verified)</span></label>
                    <input id="ms-email" type="email" name="email" value="{{ old('email') }}" required class="input-gb" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-muted mb-1.5">Password *</label>
                    <div class="relative">
                        <input id="ms-pass" type="password" name="password" required minlength="6" class="input-gb pr-12" placeholder="Min 6 characters">
                        <button type="button" onclick="const i=document.getElementById('ms-pass');i.type=i.type==='password'?'text':'password'" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg flex items-center justify-center text-muted" aria-label="Show password">👁</button>
                    </div>
                </div>
                <p id="ms-s1-err" class="hidden text-xs font-semibold text-red-600 dark:text-red-400"></p>
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 text-xs text-muted space-y-1">
                    <div class="font-bold text-[var(--ink)]">Included free:</div>
                    <div>• Active 7-day Home Workout split &amp; Calorie/Water tracker</div>
                    <div>• Find &amp; join nearby gyms via GPS to unlock 3 AI scans/day, Gym Store &amp; Leaderboard</div>
                </div>
                <button type="button" onclick="msGoStep2()" class="btn-primary w-full py-3.5 text-base">Send Email OTP ›››</button>
            </div>

            <!-- Step 2: Real-Time Email OTP Verification -->
            <div id="ms-step-2" class="hidden space-y-4">
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-4 text-center">
                    <div class="text-xs font-semibold text-muted">6-digit OTP sent to</div>
                    <div id="ms-otp-email-label" class="font-bold text-sm mt-0.5 break-all"></div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-muted mb-1.5 text-center">Enter 6-Digit Email OTP</label>
                    <input id="ms-otp" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" class="input-gb text-center font-mono text-2xl tracking-[0.35em]" placeholder="••••••">
                </div>

                <p id="ms-otp-status" class="text-xs text-center font-semibold text-muted"></p>

                <div class="flex gap-2.5">
                    <button type="button" onclick="msShowStep(1)" class="btn-secondary px-4">←</button>
                    <button id="ms-verify-btn" type="button" onclick="msVerifyAndCreate()" class="btn-primary flex-1 py-3.5 text-base">Verify &amp; Start Free</button>
                </div>

                <div class="text-center">
                    <button id="ms-resend-btn" type="button" onclick="msSendOtp()" class="text-xs font-bold text-[var(--o)] hover:underline">Resend OTP</button>
                </div>
            </div>
        </form>

        <p class="text-center text-xs text-muted mt-5">
            Already have an account? <a href="{{ route('member.login') }}" class="font-bold text-[var(--o)] hover:underline">Sign In</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
const MS_CSRF = document.querySelector('meta[name=csrf-token]').content;
let msCurrentEmail = '';
let msEmailVerified = false;

function msShowStep(n) {
    [1, 2].forEach(i => {
        document.getElementById('ms-step-' + i).classList.toggle('hidden', i !== n);
        document.getElementById('ms-prog-' + i).style.background = i <= n ? 'var(--o)' : 'var(--line)';
    });
    document.getElementById('ms-sub').textContent = n === 1
        ? 'Step 1 of 2 — Create your free account with email OTP verification.'
        : 'Step 2 of 2 — Confirm your email to prevent fake accounts.';
}

async function msGoStep2() {
    const name = document.getElementById('ms-name').value.trim();
    const email = document.getElementById('ms-email').value.trim().toLowerCase();
    const pass = document.getElementById('ms-pass').value;
    const err = document.getElementById('ms-s1-err');

    if (!name || !email.includes('@') || !email.includes('.') || pass.length < 6) {
        err.textContent = 'Enter your name, a valid email address, and a password (min 6 characters).';
        err.classList.remove('hidden');
        return;
    }
    err.classList.add('hidden');
    document.getElementById('ms-otp-email-label').textContent = email;

    const changed = email !== msCurrentEmail;
    msCurrentEmail = email;
    msShowStep(2);
    if (changed || !msEmailVerified) {
        msEmailVerified = false;
        await msSendOtp();
    }
}

async function msSendOtp() {
    const st = document.getElementById('ms-otp-status');
    const btn = document.getElementById('ms-resend-btn');
    btn.disabled = true;
    st.textContent = 'Sending 6-digit OTP…';
    st.className = 'text-xs text-center font-semibold text-muted';
    try {
        const res = await fetch('/member/signup/send-otp', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': MS_CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ email: msCurrentEmail })
        });
        const data = await res.json();
        st.textContent = data.message || (res.ok ? 'OTP sent!' : 'Could not send OTP.');
        st.className = res.ok
            ? 'text-xs text-center font-semibold text-emerald-600 dark:text-emerald-400'
            : 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    } catch (e) {
        st.textContent = 'Network error sending OTP. Please try again.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    }
    btn.disabled = false;
}

async function msVerifyAndCreate() {
    const otp = document.getElementById('ms-otp').value.replace(/\D+/g, '');
    const st = document.getElementById('ms-otp-status');
    const btn = document.getElementById('ms-verify-btn');

    if (msEmailVerified) {
        document.getElementById('ms-form').submit();
        return;
    }

    if (otp.length !== 6) {
        st.textContent = 'Enter the 6-digit OTP from your email.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
        return;
    }

    btn.disabled = true;
    st.textContent = 'Verifying OTP…';
    st.className = 'text-xs text-center font-semibold text-muted';

    try {
        const res = await fetch('/member/signup/verify-otp', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': MS_CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ email: msCurrentEmail, otp })
        });
        const data = await res.json();
        if (res.ok && data.verified) {
            msEmailVerified = true;
            st.textContent = '✓ Email verified! Creating your account…';
            st.className = 'text-xs text-center font-semibold text-emerald-600 dark:text-emerald-400';
            document.getElementById('ms-form').submit();
            return;
        }
        st.textContent = data.message || 'Invalid OTP.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    } catch (e) {
        st.textContent = 'Network error verifying OTP. Please try again.';
        st.className = 'text-xs text-center font-semibold text-red-600 dark:text-red-400';
    }
    btn.disabled = false;
}
</script>
@endpush

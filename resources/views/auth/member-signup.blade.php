@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Free Home Workout Sign Up — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-6 sm:p-7">
        <a href="{{ route('member.login') }}" class="text-sm font-semibold text-muted hover:text-[var(--o)]">&larr; Back to Login</a>
        <div class="mt-4 mb-6">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">100% Free Forever</span>
            <h1 class="text-2xl font-extrabold">Start Home Workout</h1>
            <p class="text-sm text-muted mt-1">Track calories, water, AI food scans &amp; 1,300+ exercise GIFs — no gym membership needed.</p>
        </div>

        <form method="POST" action="{{ route('member.signup.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Your Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input-gb" placeholder="Full Name">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Email or 10-Digit Mobile *</label>
                <input type="text" name="identifier" value="{{ old('identifier') }}" required class="input-gb" placeholder="you@example.com or 9876543210">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Password *</label>
                <div class="relative">
                    <input id="ms-pass" type="password" name="password" required minlength="6" class="input-gb pr-12" placeholder="Min 6 characters">
                    <button type="button" onclick="const i=document.getElementById('ms-pass');i.type=i.type==='password'?'text':'password'" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg flex items-center justify-center text-muted" aria-label="Show password">👁</button>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-3.5 text-base">Start Free Now ›››</button>
        </form>

        <p class="text-center text-xs text-muted mt-5">
            Already have an account? <a href="{{ route('member.login') }}" class="font-bold text-[var(--o)] hover:underline">Sign In</a>
        </p>
    </div>
</div>
@endsection

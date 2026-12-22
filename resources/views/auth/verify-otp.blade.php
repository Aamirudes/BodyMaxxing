@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Verify OTP — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-7">
        <a href="{{ route('password.forgot') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Resend OTP</a>
        <h1 class="text-2xl font-extrabold mt-4">Verify OTP</h1>
        <p class="text-sm text-muted mt-1 mb-6">Enter the 6-digit code sent to your email.</p>

        <form method="POST" action="{{ route('password.verify-otp.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-muted mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="input-gb">
            </div>
            <div>
                <label class="block text-sm text-muted mb-1.5">6-Digit OTP</label>
                <input type="text" name="otp" required maxlength="6" class="input-gb font-mono text-center text-xl tracking-widest" placeholder="123456">
            </div>
            <button type="submit" class="btn-primary w-full py-3">Verify OTP</button>
        </form>
    </div>
</div>
@endsection

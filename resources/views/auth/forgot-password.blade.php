@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Forgot Password — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-7">
        <a href="{{ route('login') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back to Login</a>
        <h1 class="text-2xl font-extrabold mt-4">Forgot Password</h1>
        <p class="text-sm text-muted mt-1 mb-6">We will email a 6-digit OTP to your registered email address.</p>

        <form method="POST" action="{{ route('password.send-otp') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-muted mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input-gb" placeholder="you@example.com">
            </div>
            <button type="submit" class="btn-primary w-full py-3">Send OTP</button>
        </form>
    </div>
</div>
@endsection

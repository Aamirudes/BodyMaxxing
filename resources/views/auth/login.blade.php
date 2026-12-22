@extends('layouts.app', ['portal' => 'public'])
@section('title', $isAdmin ? 'Admin Sign In — BodyMaxxing' : 'Owner Sign In — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-7">
        <a href="{{ route('home') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back</a>
        <div class="mt-4 mb-6">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">
                {{ $isAdmin ? 'Admin Portal' : 'Gym Owner' }}
            </span>
            <h1 class="text-2xl font-extrabold">{{ $isAdmin ? 'Admin Sign In' : 'Welcome Back' }}</h1>
            <p class="text-sm text-muted mt-1">Sign in using your registered mobile number, email, or username.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="is_admin" value="{{ $isAdmin ? 1 : 0 }}">

            <div>
                <label class="block text-sm font-medium text-muted mb-1.5">{{ $isAdmin ? 'Admin Username / Email' : 'Mobile (+91...) or Email' }}</label>
                <input type="text" name="identifier" value="{{ old('identifier') }}" required class="input-gb" placeholder="{{ $isAdmin ? 'admin' : '+919876543210 or you@email.com' }}">
            </div>

            <div>
                <label class="block text-sm font-medium text-muted mb-1.5">Password</label>
                <input type="password" name="password" required class="input-gb" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-primary w-full py-3 mt-2">Sign In</button>
        </form>

        <div class="mt-6 flex items-center justify-between text-sm">
            <a href="{{ route('password.forgot') }}" class="text-muted hover:text-[var(--o)]">Forgot Password?</a>
            @unless($isAdmin)
                <a href="{{ route('register') }}" class="text-[var(--o)] font-semibold hover:underline">Register a Gym</a>
            @endunless
        </div>
    </div>
</div>
@endsection

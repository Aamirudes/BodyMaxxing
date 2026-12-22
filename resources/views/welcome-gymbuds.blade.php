@extends('layouts.app', ['portal' => 'public'])
@section('title', 'BodyMaxxing — Manage Your Gym Like a Pro')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-surface border border-highlight shadow-lg shadow-primary/10 mb-8">
            <span class="text-3xl font-extrabold text-primary">BM</span>
        </div>

        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight tracking-tight mb-4">
            Manage Your<br><span class="text-primary">Gym Like a Pro.</span>
        </h1>

        <p class="text-muted text-base mb-10 leading-relaxed">
            Say goodbye to diaries. Track members, QR check-ins, PT sessions, revenue analytics, and UPI payments in one sleek platform.
        </p>

        <div class="space-y-3.5">
            <a href="{{ route('register') }}" class="btn-primary w-full py-3.5 text-base">Register Gym</a>
            <a href="{{ route('login') }}" class="w-full py-3.5 text-base inline-flex items-center justify-center rounded-xl border-2 border-primary text-primary font-bold hover:bg-primary/10 transition">
                Sign In as Owner
            </a>
        </div>

        <div class="my-8 flex items-center gap-4">
            <div class="flex-1 h-px bg-highlight"></div>
            <span class="text-xs text-muted uppercase tracking-widest">OR</span>
            <div class="flex-1 h-px bg-highlight"></div>
        </div>

        <a href="{{ route('member.login') }}" class="btn-secondary w-full py-3.5 text-base">
            Enter Member Arena
        </a>

        <div class="mt-8 text-center">
            <a href="{{ route('admin.login') }}" class="text-sm text-muted underline hover:text-primary transition">Admin Portal</a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app', ['portal' => 'public'])
@section('title', 'BodyMaxxing — Fitness Tracker & Gym Platform')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10">
    <div class="max-w-md w-full text-center">
        <div class="flex justify-end mb-2">
            <button type="button" onclick="toggleBmTheme()" class="btn-secondary py-2 px-3 min-h-0 text-sm" aria-label="Toggle theme">◐</button>
        </div>

        <p class="text-sm font-semibold text-muted tracking-wide uppercase">Welcome to</p>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mt-1 mb-2">BodyMaxxing</h1>
        <p class="text-sm text-muted mb-5">Health, calories, workouts &amp; smart gym management — all synced in one app.</p>

        <svg viewBox="0 0 300 220" class="w-full max-w-[300px] mx-auto mb-6" aria-hidden="true">
            <circle cx="70" cy="56" r="46" fill="#7dd3fc"/>
            <circle cx="222" cy="126" r="82" fill="#cfe9ff"/>
            <path d="M0 215q30-85 70 0zM225 215q40-105 75 0z" fill="#93c5fd"/>
            <g stroke-linecap="round" stroke-linejoin="round" fill="none">
                <path d="M125 204l5-48 22-22 22 22 6 48" stroke="#1f6bff" stroke-width="18"/>
                <path d="M152 134V88" stroke="#0b5cad" stroke-width="30"/>
                <path d="M148 94l-38-8V44M158 94l38-8V44" stroke="#f2a67c" stroke-width="12"/>
                <path d="M62 42h182" stroke="#171a21" stroke-width="7"/>
                <path d="M68 20v44M82 26v32M238 20v44M224 26v32" stroke="#171a21" stroke-width="11"/>
                <circle cx="153" cy="64" r="17" fill="#f2a67c"/>
            </g>
        </svg>

        <div class="grid grid-cols-3 gap-2.5 mb-6 text-left">
            <div class="bento-orange p-3">
                <small class="text-[11px] opacity-90 block">Calories</small>
                <b class="text-lg">Track</b>
            </div>
            <div class="bento-blue p-3">
                <small class="text-[11px] opacity-90 block">Hydration</small>
                <b class="text-lg">Sync</b>
            </div>
            <div class="bento-lime p-3">
                <small class="text-[11px] opacity-80 block">Workouts</small>
                <b class="text-lg">Crush</b>
            </div>
        </div>

        <div class="space-y-3">
            <a href="{{ route('member.login') }}" class="btn-primary w-full py-3.5 text-base">Enter Member Arena &nbsp;›››</a>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('register') }}" class="btn-secondary w-full text-sm">Register Gym</a>
                <a href="{{ route('login') }}" class="btn-secondary w-full text-sm">Owner Sign In</a>
            </div>
        </div>

        <div class="mt-7">
            <a href="{{ route('admin.login') }}" class="text-xs text-muted underline hover:text-[var(--o)] transition">Admin Portal</a>
        </div>
    </div>
</div>
@endsection

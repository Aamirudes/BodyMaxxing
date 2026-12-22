@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Member Arena Login — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-7">
        <a href="{{ route('home') }}" class="text-sm text-muted hover:text-[var(--o)]">&larr; Back</a>
        <div class="mt-4 mb-6">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">Member Arena</span>
            <h1 class="text-2xl font-extrabold">Enter Your Arena</h1>
            <p class="text-sm text-muted mt-1">Enter the 8-character Member Token shared by your gym owner.</p>
        </div>

        <form method="POST" action="{{ route('member.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-muted mb-1.5">Member Token</label>
                <input type="text" name="member_token" value="{{ old('member_token') }}" required maxlength="12"
                       class="input-gb uppercase font-mono text-center text-lg tracking-widest" placeholder="A1B2C3D4">
            </div>
            <button type="submit" class="btn-primary w-full py-3 mt-2">Enter Arena</button>
        </form>
    </div>
</div>
@endsection

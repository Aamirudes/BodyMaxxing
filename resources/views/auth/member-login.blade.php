@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Member Arena Login — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-6 sm:p-7">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-muted hover:text-[var(--o)]">&larr; Back</a>
        <div class="mt-4 mb-5">
            <span class="inline-block text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-3">Member Arena</span>
            <h1 class="text-2xl font-extrabold">Enter Your Arena</h1>
            <p class="text-sm text-muted mt-1">Sign in with your Gym Token or free Home Workout account.</p>
        </div>

        <!-- Mode Toggle Tabs -->
        <div class="grid grid-cols-2 gap-1.5 p-1 rounded-full bg-[var(--soft)] border border-[var(--line)] mb-5">
            <button type="button" id="mtab-token" onclick="setMLoginTab('token')" class="min-h-[40px] rounded-full text-xs font-extrabold transition bg-[#07131f] text-white dark:bg-white dark:text-black">
                Gym Token
            </button>
            <button type="button" id="mtab-solo" onclick="setMLoginTab('solo')" class="min-h-[40px] rounded-full text-xs font-extrabold transition text-muted">
                Free / Home User
            </button>
        </div>

        <!-- Gym Member Token Login -->
        <form id="mform-token" method="POST" action="{{ route('member.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Member Token</label>
                <input type="text" name="member_token" value="{{ old('member_token') }}" required maxlength="16"
                       class="input-gb uppercase font-mono text-center text-lg tracking-widest" placeholder="A1B2C3D4">
            </div>
            <button type="submit" class="btn-primary w-full py-3">Enter Gym Arena</button>
        </form>

        <!-- Free / Home Workout User Login -->
        <form id="mform-solo" method="POST" action="{{ route('member.login.post') }}" class="hidden space-y-4">
            @csrf
            <input type="hidden" name="solo_login" value="1">
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Email or 10-Digit Mobile</label>
                <input type="text" name="identifier" value="{{ old('identifier') }}" required class="input-gb" placeholder="you@example.com or 9876543210">
            </div>
            <div>
                <label class="block text-xs font-semibold text-muted mb-1.5">Password</label>
                <div class="relative">
                    <input id="ml-pass" type="password" name="password" required class="input-gb pr-12" placeholder="Your password">
                    <button type="button" onclick="const i=document.getElementById('ml-pass');i.type=i.type==='password'?'text':'password'" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg flex items-center justify-center text-muted" aria-label="Show password">👁</button>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full py-3">Sign In</button>
        </form>

        <div class="mt-6 pt-4 border-t border-[var(--line)] text-center">
            <p class="text-xs text-muted mb-2">No gym membership? Train at home for free.</p>
            <a href="{{ route('member.signup') }}" class="btn-secondary w-full text-sm">Create Free Home Account →</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setMLoginTab(mode) {
    const isToken = mode === 'token';
    document.getElementById('mform-token').classList.toggle('hidden', !isToken);
    document.getElementById('mform-solo').classList.toggle('hidden', isToken);
    document.getElementById('mtab-token').className = 'min-h-[40px] rounded-full text-xs font-extrabold transition ' + (isToken ? 'bg-[#07131f] text-white dark:bg-white dark:text-black' : 'text-muted');
    document.getElementById('mtab-solo').className = 'min-h-[40px] rounded-full text-xs font-extrabold transition ' + (!isToken ? 'bg-[#07131f] text-white dark:bg-white dark:text-black' : 'text-muted');
}
@if(old('solo_login'))
    setMLoginTab('solo');
@endif
</script>
@endpush

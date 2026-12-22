@extends('layouts.app', ['portal' => 'public'])
@section('title', 'Reset Password — BodyMaxxing')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-12">
    <div class="max-w-md w-full card p-7">
        <h1 class="text-2xl font-extrabold">Set New Password</h1>
        <p class="text-sm text-muted mt-1 mb-6">Choose a strong password for your account.</p>

        <form method="POST" action="{{ route('password.reset.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-muted mb-1.5">New Password</label>
                <input type="password" name="password" required minlength="6" class="input-gb">
            </div>
            <div>
                <label class="block text-sm text-muted mb-1.5">Confirm New Password</label>
                <input type="password" name="password_confirmation" required minlength="6" class="input-gb">
            </div>
            <button type="submit" class="btn-primary w-full py-3">Update Password</button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Gym Check-in QR — BodyMaxxing')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
@endpush

@section('content')
<div class="max-w-lg mx-auto text-center">
    <h1 class="no-print text-3xl font-extrabold mb-2">Gym Check-in QR Code</h1>
    <p class="no-print text-sm text-muted mb-8">Print and place this QR code at your reception desk. Members scan it to log attendance & build streaks.</p>

    <div class="card p-8 inline-block w-full bg-white text-black">
        <div class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">Scan to Check In</div>
        <h2 class="text-2xl font-extrabold mb-6">{{ $owner->gym_name }}</h2>
        <div id="gym-qr" class="flex justify-center mb-5"></div>
        <div class="text-xs text-gray-500 font-mono">GYM ID: {{ $owner->id }}</div>
    </div>

    <div class="no-print mt-6 flex justify-center gap-3">
        <button type="button" onclick="window.print()" class="btn-primary">Print QR Poster</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
new QRCode(document.getElementById('gym-qr'), {
    text: '{{ $owner->id }}',
    width: 240,
    height: 240,
    colorDark: '#0D0D12',
    colorLight: '#FFFFFF',
    correctLevel: QRCode.CorrectLevel.H
});
</script>
@endpush

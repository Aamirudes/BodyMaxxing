@extends('layouts.app', ['portal' => 'member'])
@section('title', 'Check In — BodyMaxxing')
@push('head')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endpush

@section('content')
<div class="max-w-lg mx-auto text-center">
    <h1 class="text-3xl font-extrabold mb-2">Gym Check-In</h1>
    <p class="text-sm text-muted mb-6">Scan the QR code at {{ $gym?->gym_name ?? 'your gym' }} reception to log today's workout.</p>

    <div class="card p-5 mb-6">
        <div id="qr-reader" class="rounded-xl overflow-hidden bg-[var(--soft)]"></div>
        <p id="scan-status" class="text-xs text-muted mt-3">Camera scanner ready (or use quick check-in below).</p>
    </div>

    <form id="checkin-form" method="POST" action="{{ route('member.checkin.submit') }}" class="card p-5 space-y-3">
        @csrf
        <input type="hidden" id="gym_id_input" name="gym_id" value="{{ $member->gym_id }}">
        <button type="submit" class="btn-primary w-full py-3">Quick Check-In for Today</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
try {
    const scanner = new Html5QrcodeScanner('qr-reader', { fps: 10, qrbox: 220 }, false);
    scanner.render((decodedText) => {
        document.getElementById('gym_id_input').value = decodedText.trim();
        document.getElementById('scan-status').textContent = 'QR detected! Checking you in...';
        scanner.clear();
        document.getElementById('checkin-form').submit();
    }, () => {});
} catch (e) {
    document.getElementById('scan-status').textContent = 'Camera unavailable — use Quick Check-In below.';
}
</script>
@endpush

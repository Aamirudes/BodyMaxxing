@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Gym Check-in QR — BodyMaxxing')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
@endpush

@section('content')
<div class="max-w-md mx-auto text-center">
    <div class="no-print mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Check-in QR Code</h1>
        <p class="text-sm text-muted mt-1">Print and place at reception so members can scan to log attendance.</p>
    </div>

    <div class="card p-6 sm:p-8 w-full bg-white text-slate-900 border border-slate-200/80">
        <div class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-widest text-slate-500 font-bold mb-2">
            <span class="w-1.5 h-1.5 rounded-full bg-[#e8590c]"></span>
            Scan to Check In
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 mb-6">{{ $owner->gym_name }}</h2>
        <div class="inline-flex p-4 rounded-2xl border border-slate-200 bg-white mb-5 max-w-full">
            <div id="gym-qr" class="flex justify-center [&>img]:max-w-full [&>img]:h-auto [&>canvas]:max-w-full [&>canvas]:h-auto"></div>
        </div>
        <div class="flex items-center justify-center gap-2">
            <span class="text-xs text-slate-500 font-mono bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-full">GYM ID: {{ $owner->id }}</span>
        </div>
        <div class="text-[11px] text-slate-400 font-semibold tracking-wider uppercase mt-5">Powered by BodyMaxxing</div>
    </div>

    <div class="no-print mt-5 flex flex-col sm:flex-row justify-center gap-2.5">
        <button type="button" onclick="window.print()" class="btn-primary w-full sm:w-auto px-6">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/>
            </svg>
            Print QR Poster
        </button>
        <button type="button" onclick="copyText('{{ $owner->id }}', this)" class="btn-secondary w-full sm:w-auto px-5">Copy Gym ID</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
new QRCode(document.getElementById('gym-qr'), {
    text: '{{ $owner->id }}',
    width: 230,
    height: 230,
    colorDark: '#0f1f33',
    colorLight: '#FFFFFF',
    correctLevel: QRCode.CorrectLevel.H
});
</script>
@endpush

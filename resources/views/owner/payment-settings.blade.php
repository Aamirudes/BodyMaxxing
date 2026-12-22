@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'My UPI Settings — BodyMaxxing')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Payment &amp; UPI Settings</h1>
        <p class="text-sm text-muted mt-1">These details are shown to your gym members inside the Gym Store.</p>
    </div>

    <form method="POST" action="{{ route('owner.payment-settings.update') }}" enctype="multipart/form-data" class="card p-5 sm:p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-medium text-muted mb-1.5">PhonePe / UPI ID</label>
            <input type="text" name="upi_id" value="{{ old('upi_id', $owner->upi_id) }}" class="input-gb font-mono" placeholder="yourgym@ybl">
            <p class="text-[11px] text-muted mt-1">Members are redirected to their UPI app to pay this ID directly during checkout.</p>
        </div>

        <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-4">
            <label class="block text-xs font-bold text-[var(--ink)] mb-1">Online Payment Flat Discount (₹)</label>
            <input type="number" name="online_discount_flat" min="0" step="1" value="{{ old('online_discount_flat', (float) ($owner->online_discount_flat ?? 0)) }}" class="input-gb" placeholder="e.g. 100">
            <p class="text-[11px] text-muted mt-1.5">Offer a flat discount when members choose <strong>Pay Now (UPI)</strong> at the Gym Store. Set <strong>0</strong> for no discount.</p>
        </div>

        @if($owner->upi_qr_url)
            <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-4 flex flex-col items-center gap-2">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-muted">Current UPI QR</div>
                <div class="w-44 h-44 bg-white rounded-xl p-2.5 border border-[var(--line)] shadow-sm">
                    <img src="{{ url($owner->upi_qr_url) }}" alt="Gym UPI QR" class="w-full h-full object-contain">
                </div>
            </div>
        @endif

        <div>
            <label class="block text-xs font-medium text-muted mb-1.5">{{ $owner->upi_qr_url ? 'Replace UPI QR Code Image' : 'Upload UPI QR Code Image' }}</label>
            <input type="file" name="upi_qr" accept="image/*" class="input-gb text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[var(--soft)] file:text-[var(--ink)] file:font-semibold file:text-xs">
        </div>

        <button type="submit" class="btn-primary w-full">Save Payment Settings</button>
    </form>
</div>
@endsection

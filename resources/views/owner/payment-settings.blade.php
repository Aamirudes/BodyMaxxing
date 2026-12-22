@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'My UPI Settings — BodyMaxxing')

@section('content')
<div class="max-w-xl">
    <h1 class="text-3xl font-extrabold mb-2">My Gym UPI Details</h1>
    <p class="text-sm text-muted mb-8">These payment details are shown to your gym members inside the Gym Store.</p>

    <form method="POST" action="{{ route('owner.payment-settings.update') }}" enctype="multipart/form-data" class="card p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm text-muted mb-1.5">PhonePe / UPI ID</label>
            <input type="text" name="upi_id" value="{{ old('upi_id', $owner->upi_id) }}" class="input-gb font-mono" placeholder="yourgym@ybl">
        </div>

        @if($owner->upi_qr_url)
            <div class="w-44 h-44 bg-white rounded-xl p-2 mx-auto">
                <img src="{{ url($owner->upi_qr_url) }}" alt="Gym UPI QR" class="w-full h-full object-contain">
            </div>
        @endif

        <div>
            <label class="block text-sm text-muted mb-1.5">Upload UPI QR Code Image</label>
            <input type="file" name="upi_qr" accept="image/*" class="input-gb text-sm">
        </div>

        <button type="submit" class="btn-primary w-full py-3">Save Payment Settings</button>
    </form>
</div>
@endsection

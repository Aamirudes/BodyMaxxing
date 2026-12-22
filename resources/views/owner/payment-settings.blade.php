@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'UPI & Gym Location — BodyMaxxing')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Payment &amp; Gym Location</h1>
        <p class="text-sm text-muted mt-1">Manage your UPI details for Gym Store and pin your gym GPS so nearby free users can find &amp; join you.</p>
    </div>

    <form method="POST" action="{{ route('owner.payment-settings.update') }}" enctype="multipart/form-data" class="card p-5 sm:p-6 space-y-6">
        @csrf

        <!-- UPI Section -->
        <div class="space-y-4">
            <div class="text-xs font-bold uppercase tracking-wider text-[var(--o)]">Store UPI Settings</div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">PhonePe / UPI ID</label>
                <input type="text" name="upi_id" value="{{ old('upi_id', $owner->upi_id) }}" class="input-gb font-mono" placeholder="yourgym@ybl">
                <p class="text-[11px] text-muted mt-1">Members are redirected to their UPI app to pay this ID directly during checkout.</p>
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
        </div>

        <hr class="border-[var(--line)]">

        <!-- Gym Location & GPS Pin Section -->
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="text-xs font-bold uppercase tracking-wider text-[var(--o)]">Nearby Gym Listing &amp; GPS</div>
                <button type="button" onclick="pinOwnerGps()" class="btn-secondary text-xs py-1.5 px-3">📍 Use My GPS Location</button>
            </div>
            <p id="gps-status" class="hidden text-xs font-semibold"></p>

            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Street Address / Landmark</label>
                <input type="text" name="gym_address" value="{{ old('gym_address', $owner->gym_address) }}" class="input-gb" placeholder="2nd Floor, MG Road, Near Metro Station">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">City</label>
                    <input type="text" name="gym_city" value="{{ old('gym_city', $owner->gym_city) }}" class="input-gb" placeholder="Jaipur">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Pincode</label>
                    <input type="text" name="gym_pincode" value="{{ old('gym_pincode', $owner->gym_pincode) }}" class="input-gb" placeholder="302001">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Latitude (GPS)</label>
                    <input id="gym-lat" type="number" step="any" name="gym_latitude" value="{{ old('gym_latitude', $owner->gym_latitude) }}" class="input-gb font-mono text-sm" placeholder="26.9124">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">Longitude (GPS)</label>
                    <input id="gym-lng" type="number" step="any" name="gym_longitude" value="{{ old('gym_longitude', $owner->gym_longitude) }}" class="input-gb font-mono text-sm" placeholder="75.7873">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Monthly Membership Fee (₹, optional)</label>
                <input type="number" min="0" name="monthly_membership_fee" value="{{ old('monthly_membership_fee', $owner->monthly_membership_fee) }}" class="input-gb" placeholder="999">
                <p class="text-[11px] text-muted mt-1">Shown on the "Join a Gym" listing page so free users can compare &amp; message you on WhatsApp.</p>
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">Save Payment &amp; Location Settings</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function pinOwnerGps() {
    const st = document.getElementById('gps-status');
    st.classList.remove('hidden');
    if (!navigator.geolocation) {
        st.textContent = 'GPS geolocation is not supported on this browser.';
        st.className = 'text-xs font-semibold text-red-600 dark:text-red-400';
        return;
    }
    st.textContent = 'Detecting your current GPS location…';
    st.className = 'text-xs font-semibold text-muted';
    navigator.geolocation.getCurrentPosition(
        pos => {
            document.getElementById('gym-lat').value = pos.coords.latitude.toFixed(7);
            document.getElementById('gym-lng').value = pos.coords.longitude.toFixed(7);
            st.textContent = '✓ GPS pinned! Click Save to publish your gym location.';
            st.className = 'text-xs font-semibold text-emerald-600 dark:text-emerald-400';
        },
        () => {
            st.textContent = 'Location permission denied. Enter latitude & longitude manually.';
            st.className = 'text-xs font-semibold text-red-600 dark:text-red-400';
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}
</script>
@endpush

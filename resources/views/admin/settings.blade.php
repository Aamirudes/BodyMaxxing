@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'UPI & Platform Settings — BodyMaxxing Admin')

@section('content')
<div class="max-w-3xl">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold">UPI Payment & App Settings</h1>
        <p class="text-sm text-muted mt-1">All gym owner registration & renewal payments go directly to the UPI ID and QR code configured here.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card p-6 space-y-5">
            <h2 class="font-bold text-lg text-[var(--o)]">Your UPI Payment Settings</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-muted mb-1.5">Admin UPI ID</label>
                    <input type="text" name="admin_upi_id" value="{{ old('admin_upi_id', $settings->admin_upi_id) }}" class="input-gb font-mono" placeholder="yourname@okaxis">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Payee Display Name</label>
                    <input type="text" name="admin_upi_name" value="{{ old('admin_upi_name', $settings->admin_upi_name) }}" class="input-gb" placeholder="BodyMaxxing">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm text-muted mb-1.5">Monthly Subscription Fee (₹ INR) *</label>
                    <input type="number" name="monthly_fee" value="{{ old('monthly_fee', $settings->monthly_fee) }}" min="0" required class="input-gb">
                </div>
            </div>

            <div class="pt-4 border-t border-[var(--line)] flex flex-col sm:flex-row items-center gap-6">
                <div class="w-44 h-44 bg-[var(--soft)] border border-[var(--line)] rounded-2xl p-2 flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($settings->qrPublicUrl())
                        <img src="{{ $settings->qrPublicUrl() }}" alt="Global UPI QR" class="w-full h-full object-contain bg-white rounded-xl">
                    @else
                        <span class="text-xs text-muted text-center px-3">No QR uploaded yet</span>
                    @endif
                </div>
                <div class="flex-1 w-full space-y-3">
                    <label class="block text-sm text-muted">Upload New UPI QR Code Image</label>
                    <input type="file" name="global_qr" accept="image/*" class="input-gb text-sm">
                    <p class="text-xs text-muted">Stored locally inside <code class="text-ink">public/uploads/settings/</code> — no Cloudinary needed.</p>
                    @if($upiPreviewLink)
                        <a href="{{ $upiPreviewLink }}" class="inline-block text-xs text-[var(--o)] underline">Test UPI pay link ({{ $settings->admin_upi_id }})</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card p-6 space-y-4">
            <h2 class="font-bold text-lg">In-App Updater Settings (Optional Flutter APK)</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-muted mb-1.5">Latest App Version</label>
                    <input type="text" name="latest_app_version" value="{{ old('latest_app_version', $settings->latest_app_version) }}" class="input-gb" placeholder="1.0.0">
                </div>
                <div>
                    <label class="block text-sm text-muted mb-1.5">Direct APK Download URL</label>
                    <input type="url" name="latest_apk_url" value="{{ old('latest_apk_url', $settings->latest_apk_url) }}" class="input-gb" placeholder="https://yourdomain.com/app-release.apk">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary px-8 py-3">Save All Settings</button>
    </form>
</div>
@endsection

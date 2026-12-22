@extends('layouts.app', ['portal' => 'member'])
@section('title', 'Gym Store — BodyMaxxing')

@section('content')
<div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div>
        <h1 class="text-3xl font-extrabold">{{ $gym?->gym_name ?? 'Gym' }} Store</h1>
        <p class="text-sm text-muted mt-1">Supplements, pre-bookings, and PT packages.</p>
    </div>

    @if($gym && ($gym->upi_id || $gym->upi_qr_url))
        <div class="card p-4 flex items-center gap-4">
            @if($gym->upi_qr_url)
                <img src="{{ url($gym->upi_qr_url) }}" alt="Gym UPI QR" class="w-16 h-16 bg-white rounded-lg p-1 object-contain">
            @endif
            <div class="text-sm">
                <div class="text-xs text-muted">Pay gym via UPI</div>
                @if($gym->upi_id)
                    <div class="font-mono font-bold text-[var(--o)]">{{ $gym->upi_id }}</div>
                    <button type="button" onclick="copyText('{{ $gym->upi_id }}', this)" class="text-xs underline text-muted">Copy UPI ID</button>
                @endif
            </div>
        </div>
    @endif
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($products as $p)
        @php
            $waNum = $gym ? preg_replace('/[^0-9]/', '', $gym->mobile) : '';
            $waMsg = urlencode("Hi, I'm {$member->name} and I'd like to inquire/buy: {$p->name} (₹{$p->price}).");
        @endphp
        <div class="card overflow-hidden flex flex-col">
            <div class="h-44 bg-[var(--soft)] flex items-center justify-center overflow-hidden">
                @if($p->imagePublicUrl())
                    <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-xs text-muted uppercase">Product</span>
                @endif
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <span class="text-[11px] uppercase tracking-wider text-[var(--o)] font-bold">{{ $p->type }}</span>
                <h2 class="font-bold text-lg mt-0.5">{{ $p->name }}</h2>
                <div class="text-2xl font-extrabold text-[var(--o)] mt-1">₹{{ number_format($p->price) }}</div>
                @if($p->type === 'pt-package')
                    <div class="text-xs text-muted mt-1">{{ $p->pt_sessions }} personal training sessions</div>
                @else
                    <div class="text-xs text-muted mt-1">Stock: {{ $p->quantity }}</div>
                @endif
                @if($waNum)
                    <a href="https://wa.me/{{ $waNum }}?text={{ $waMsg }}" target="_blank" class="btn-primary w-full py-2 text-sm mt-4">Order via WhatsApp</a>
                @endif
            </div>
        </div>
    @empty
        <div class="sm:col-span-2 lg:col-span-3 card p-10 text-center text-muted">No products available right now.</div>
    @endforelse
</div>
@endsection

@extends('layouts.app', ['portal' => 'admin'])
@section('title', 'Ecosystem Hub — BodyMaxxing Admin')

@section('content')
<div class="space-y-6 rise">
    <div>
        <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">Platform Monetization</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Ecosystem Hub</h1>
        <p class="text-sm text-muted mt-1">Manage City War challenges, Central Dropship Store, Verified Trainers &amp; Day-Pass revenue.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bento-lime p-4">
            <div class="text-[11px] font-bold uppercase opacity-80">Day-Pass Revenue</div>
            <div class="text-3xl font-black mt-1">₹{{ number_format($dayPassRevenue) }}</div>
            <div class="text-xs opacity-80">{{ $totalDayPasses }} passes sold</div>
        </div>
        <div class="bento-orange p-4">
            <div class="text-[11px] font-bold uppercase opacity-85">Live Challenges</div>
            <div class="text-3xl font-black mt-1">{{ $challenges->count() }}</div>
            <div class="text-xs opacity-85">City Wars active</div>
        </div>
        <div class="bento-blue p-4">
            <div class="text-[11px] font-bold uppercase opacity-85">Dropship SKUs</div>
            <div class="text-3xl font-black mt-1">{{ $dropshipProducts->count() }}</div>
            <div class="text-xs opacity-85">{{ $dropshipOrders->count() }} orders placed</div>
        </div>
        <div class="card p-4">
            <div class="text-[11px] font-bold uppercase text-muted">Verified Coaches</div>
            <div class="text-3xl font-black mt-1">{{ $trainers->count() }}</div>
            <div class="text-xs text-muted">Marketplace live</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-4">
        <!-- Launch City War / Challenge -->
        <form method="POST" action="{{ route('admin.ecosystem.challenges.store') }}" class="card p-5 space-y-3">
            @csrf
            <h2 class="text-lg font-extrabold">Launch City War Challenge</h2>
            <input type="text" name="title" required placeholder="e.g. Jaipur Fat-Loss Cup" class="input-gb">
            <div class="grid sm:grid-cols-2 gap-2.5">
                <input type="text" name="city" placeholder="City (blank = All India)" class="input-gb">
                <select name="type" class="input-gb">
                    <option value="checkins">Check-Ins Battle</option>
                    <option value="steps">10K Steps Battle</option>
                    <option value="streak">Streak Battle</option>
                    <option value="fatloss">Transformation Cup</option>
                </select>
                <input type="text" name="prize_label" required placeholder="Prize Label" class="input-gb" value="Beast Badge + Free Whey">
                <input type="date" name="ends_at" required class="input-gb" value="{{ now()->endOfMonth()->format('Y-m-d') }}">
            </div>
            <textarea name="description" rows="2" placeholder="Challenge rules…" class="input-gb"></textarea>
            <button type="submit" class="btn-primary w-full">Launch Challenge</button>
        </form>

        <!-- Add Central Dropship Product -->
        <form method="POST" action="{{ route('admin.ecosystem.dropship.store') }}" class="card p-5 space-y-3">
            @csrf
            <h2 class="text-lg font-extrabold">Add Dropship Product</h2>
            <div class="grid sm:grid-cols-2 gap-2.5">
                <input type="text" name="name" required placeholder="Product Name" class="input-gb">
                <input type="text" name="brand" required placeholder="Brand" class="input-gb" value="BodyMaxxing Labs">
                <select name="category" class="input-gb">
                    <option>Protein</option><option>Creatine</option><option>Pre-Workout</option><option>Vitamins</option><option>Accessories</option>
                </select>
                <input type="text" name="auth_batch_code" placeholder="Batch QR Code" class="input-gb font-mono" value="BM-2026X">
                <input type="number" step="0.01" name="mrp" required placeholder="MRP ₹" class="input-gb">
                <input type="number" step="0.01" name="price" required placeholder="Selling Price ₹" class="input-gb">
                <input type="number" step="0.1" name="owner_commission_pct" required placeholder="Owner Comm %" class="input-gb" value="12">
            </div>
            <textarea name="description" rows="2" placeholder="Short product note…" class="input-gb"></textarea>
            <button type="submit" class="btn-primary w-full">Publish to Dropship Store</button>
        </form>
    </div>

    <!-- Add Platform Trainer -->
    <form method="POST" action="{{ route('admin.ecosystem.trainers.store') }}" class="card p-5 space-y-3">
        @csrf
        <h2 class="text-lg font-extrabold">Add Platform-Verified Trainer</h2>
        <div class="grid sm:grid-cols-3 gap-2.5">
            <input type="text" name="name" required placeholder="Coach Name" class="input-gb">
            <input type="text" name="specialty" required placeholder="Specialty" class="input-gb">
            <input type="text" name="certification" placeholder="Certification" class="input-gb">
            <input type="number" name="monthly_price" required placeholder="Monthly ₹" class="input-gb" value="2499">
            <input type="number" name="form_check_price" required placeholder="Form Check ₹" class="input-gb" value="199">
            <input type="text" name="whatsapp" placeholder="WhatsApp" class="input-gb">
        </div>
        <button type="submit" class="btn-primary">Publish Verified Trainer</button>
    </form>
</div>
@endsection

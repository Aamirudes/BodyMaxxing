@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Products & PT Packages — BodyMaxxing')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Store &amp; PT Packages</h1>
        <p class="text-sm text-muted mt-1">Showcase supplements, pre-bookings, and personal training plans to members.</p>
    </div>
    <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-[var(--card)] border border-[var(--line)] text-xs font-semibold text-muted w-fit">
        {{ $products->count() }} {{ $products->count() === 1 ? 'item' : 'items' }}
    </span>
</div>

<div class="grid lg:grid-cols-3 gap-5">
    <!-- Add New Product Form -->
    <div class="card p-5 h-fit">
        <h2 class="font-bold text-base mb-4">Add New Item</h2>
        <form method="POST" action="{{ route('owner.products.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Product Name *</label>
                <input type="text" name="name" required class="input-gb" placeholder="Whey Protein 2kg">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1">Price (₹) *</label>
                    <input type="number" name="price" step="0.01" min="0" required class="input-gb" placeholder="3999">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1">Type *</label>
                    <select name="type" class="input-gb text-sm">
                        <option value="ready-to-sell">Ready to Sell</option>
                        <option value="prebooking">Prebooking</option>
                        <option value="pt-package">PT Package</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1">Stock Qty</label>
                    <input type="number" name="quantity" value="0" min="0" class="input-gb">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1">PT Sessions</label>
                    <input type="number" name="pt_sessions" value="0" min="0" class="input-gb">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1">Image (Optional)</label>
                <input type="file" name="image" accept="image/*" class="input-gb text-xs py-2 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[var(--soft)] file:text-[var(--ink)] file:font-semibold file:text-xs">
            </div>
            <button type="submit" class="btn-primary w-full">+ Add to Store</button>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 h-fit">
        @php
            $typeLabels = [
                'ready-to-sell' => 'In Stock',
                'prebooking' => 'Prebook',
                'pt-package' => 'PT Plan',
            ];
        @endphp
        @forelse($products as $p)
            <div class="card overflow-hidden flex flex-col">
                <div class="aspect-[16/10] bg-[var(--soft)] flex items-center justify-center overflow-hidden border-b border-[var(--line)]">
                    @if($p->imagePublicUrl())
                        <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center gap-1 text-muted/60">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                            <span class="text-[11px] font-medium uppercase tracking-wide">No Image</span>
                        </div>
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-bold text-sm leading-snug">{{ $p->name }}</div>
                        <span class="text-[11px] px-2.5 py-0.5 rounded-full badge-lime whitespace-nowrap flex-shrink-0">{{ $typeLabels[$p->type] ?? $p->type }}</span>
                    </div>
                    <div class="flex items-baseline justify-between gap-2 mt-1.5">
                        <div class="text-xl font-extrabold text-[var(--o)]">₹{{ number_format($p->price) }}</div>
                        @if($p->type === 'pt-package')
                            <span class="text-xs font-medium text-muted">{{ $p->pt_sessions }} sessions</span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('owner.products.stock', $p) }}" class="mt-3.5 pt-3 border-t border-[var(--line)] flex items-center gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $p->quantity }}" min="0" aria-label="Stock quantity" class="input-gb py-1.5 min-h-[40px] text-xs flex-1">
                        <button type="submit" class="btn-secondary min-h-[40px] py-1.5 px-3.5 text-xs">Save Qty</button>
                    </form>

                    <form method="POST" action="{{ route('owner.products.delete', $p) }}" class="mt-2" onsubmit="return confirm('Delete {{ $p->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger w-full min-h-[40px] py-1.5 text-xs">Delete Item</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 card p-10 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[var(--soft)] text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                </div>
                <p class="font-semibold text-sm">No store items yet</p>
                <p class="text-xs text-muted mt-1">Add your first supplement, pre-booking, or PT package using the form.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Products & PT Packages — BodyMaxxing')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold">Products & PT Packages</h1>
    <p class="text-sm text-muted mt-1">Showcase supplements, pre-bookings, and PT packages to your members.</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="card p-6 h-fit">
        <h2 class="font-bold text-lg mb-4">Add New Product</h2>
        <form method="POST" action="{{ route('owner.products.store') }}" enctype="multipart/form-data" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs text-muted mb-1">Product Name *</label>
                <input type="text" name="name" required class="input-gb" placeholder="Whey Protein 2kg">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-muted mb-1">Price (₹) *</label>
                    <input type="number" name="price" step="0.01" min="0" required class="input-gb" placeholder="3999">
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">Type *</label>
                    <select name="type" class="input-gb text-sm">
                        <option value="ready-to-sell">Ready to Sell</option>
                        <option value="prebooking">Prebooking</option>
                        <option value="pt-package">PT Package</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-muted mb-1">Stock Qty</label>
                    <input type="number" name="quantity" value="0" min="0" class="input-gb">
                </div>
                <div>
                    <label class="block text-xs text-muted mb-1">PT Sessions</label>
                    <input type="number" name="pt_sessions" value="0" min="0" class="input-gb">
                </div>
            </div>
            <div>
                <label class="block text-xs text-muted mb-1">Image (Optional)</label>
                <input type="file" name="image" accept="image/*" class="input-gb text-sm">
            </div>
            <button type="submit" class="btn-primary w-full py-2.5 text-sm">+ Add Product</button>
        </form>
    </div>

    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 h-fit">
        @forelse($products as $p)
            <div class="card overflow-hidden flex flex-col">
                <div class="h-40 bg-[var(--soft)] flex items-center justify-center overflow-hidden">
                    @if($p->imagePublicUrl())
                        <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs text-muted uppercase">No Image</span>
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-start justify-between gap-2">
                        <div class="font-bold">{{ $p->name }}</div>
                        <span class="text-xs px-2 py-0.5 rounded-full badge-lime whitespace-nowrap">{{ $p->type }}</span>
                    </div>
                    <div class="text-xl font-extrabold text-[var(--o)] mt-1">₹{{ number_format($p->price) }}</div>
                    @if($p->type === 'pt-package')
                        <div class="text-xs text-muted mt-1">{{ $p->pt_sessions }} sessions</div>
                    @endif

                    <form method="POST" action="{{ route('owner.products.stock', $p) }}" class="mt-3 flex gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="quantity" value="{{ $p->quantity }}" min="0" class="input-gb py-1.5 text-xs">
                        <button type="submit" class="btn-secondary py-1.5 px-3 text-xs">Save Qty</button>
                    </form>

                    <form method="POST" action="{{ route('owner.products.delete', $p) }}" class="mt-3" onsubmit="return confirm('Delete {{ $p->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger w-full py-1.5 text-xs">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 card p-10 text-center text-muted">No products added yet.</div>
        @endforelse
    </div>
</div>
@endsection

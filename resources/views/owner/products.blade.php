@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Store & Pickup Orders — BodyMaxxing')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Store &amp; Pickup Orders</h1>
        <p class="text-sm text-muted mt-1">Manage supplements, PT packages, and member self-pickup orders.</p>
    </div>
    <div class="flex items-center gap-2 p-1 rounded-2xl bg-[var(--card)] border border-[var(--line)] w-fit">
        <a href="{{ route('owner.products.index', ['tab' => 'catalog']) }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $activeTab === 'catalog' ? 'bg-[var(--o)] text-white shadow-sm' : 'text-muted hover:text-[var(--ink)]' }}">
            Catalog ({{ $products->count() }})
        </a>
        <a href="{{ route('owner.products.index', ['tab' => 'orders']) }}"
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 {{ $activeTab === 'orders' ? 'bg-[var(--o)] text-white shadow-sm' : 'text-muted hover:text-[var(--ink)]' }}">
            Pickup Orders
            @if($pendingOrdersCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'orders' ? 'bg-white text-[var(--o)]' : 'bg-[var(--o)] text-white' }}">{{ $pendingOrdersCount }}</span>
            @endif
        </a>
    </div>
</div>

@if($activeTab === 'orders')
    <!-- Incoming Self-Pickup Orders -->
    <div class="space-y-3">
        @php
            $statusMeta = [
                'pending' => ['Pending Pickup', 'badge-amber'],
                'ready' => ['Ready at Desk', 'badge-lime'],
                'completed' => ['Picked Up', 'badge-green'],
                'cancelled' => ['Cancelled', 'badge-red'],
            ];
            $payMeta = [
                'paid' => ['Paid', 'badge-green'],
                'verification_pending' => ['Verify UTR', 'badge-amber'],
                'initiated' => ['UPI Opened', 'badge-amber'],
                'unpaid' => ['Unpaid', 'bg-[var(--soft)] text-muted border border-[var(--line)]'],
            ];
        @endphp
        @forelse($orders as $order)
            @php
                [$sLabel, $sClass] = $statusMeta[$order->status] ?? [ucfirst($order->status), ''];
                [$pLabel, $pClass] = $payMeta[$order->payment_status] ?? [ucfirst($order->payment_status), ''];
                $waNum = $order->member ? preg_replace('/[^0-9]/', '', $order->member->whatsapp_number) : '';
                $waReady = urlencode("Hi {$order->member?->name}, your BodyMaxxing pickup order {$order->order_code} ({$order->product_name} × {$order->quantity}) is READY at reception! Show code {$order->order_code} to collect.");
            @endphp
            <div class="card p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-mono text-xs font-extrabold px-2.5 py-1 rounded-lg bg-[var(--soft)] border border-[var(--line)]">{{ $order->order_code }}</span>
                        <span class="text-[11px] px-2.5 py-0.5 rounded-full {{ $sClass }}">{{ $sLabel }}</span>
                        <span class="text-[11px] px-2.5 py-0.5 rounded-full font-semibold {{ $pClass }}">{{ $order->payment_method === 'upi' ? 'UPI · ' : 'At Desk · ' }}{{ $pLabel }}</span>
                    </div>
                    <div class="font-bold text-base">
                        {{ $order->product_name }}
                        @if($order->variant_label)<span class="text-xs font-medium text-muted">({{ $order->variant_label }})</span>@endif
                        <span class="text-[var(--o)] ml-1.5">× {{ $order->quantity }}</span>
                    </div>
                    <div class="text-xs text-muted flex flex-wrap gap-x-3 gap-y-0.5">
                        <span>Member: <strong class="text-[var(--ink)]">{{ $order->member?->name ?? 'Deleted Member' }}</strong></span>
                        @if($order->discount_amount > 0)<span class="text-emerald-600 dark:text-emerald-400 font-semibold">Online Offer: −₹{{ number_format($order->discount_amount) }}</span>@endif
                        @if($order->utr_number)<span>UTR: <strong class="font-mono text-[var(--ink)]">{{ $order->utr_number }}</strong></span>@endif
                        <span>{{ $order->created_at?->format('d M Y, h:i A') }}</span>
                    </div>
                    @if($order->notes)
                        <div class="text-xs italic text-muted">Note: "{{ $order->notes }}"</div>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center gap-2.5 flex-shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-[var(--line)]">
                    <div class="text-xl font-extrabold text-[var(--o)] sm:mr-2">₹{{ number_format($order->total_amount) }}</div>

                    <div class="flex flex-wrap gap-2">
                        @if($order->status === 'pending')
                            <form method="POST" action="{{ route('owner.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="ready">
                                <button type="submit" class="btn-secondary min-h-[38px] py-1.5 px-3 text-xs">Mark Ready</button>
                            </form>
                        @endif

                        @if(in_array($order->status, ['pending', 'ready'], true))
                            <form method="POST" action="{{ route('owner.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <input type="hidden" name="payment_status" value="paid">
                                <button type="submit" class="btn-primary min-h-[38px] py-1.5 px-3 text-xs">Mark Picked Up</button>
                            </form>
                        @endif

                        @if($waNum && in_array($order->status, ['pending', 'ready'], true))
                            <a href="https://wa.me/{{ $waNum }}?text={{ $waReady }}" target="_blank" class="btn-secondary min-h-[38px] py-1.5 px-3 text-xs">WhatsApp</a>
                        @endif

                        @if($order->status !== 'cancelled' && $order->status !== 'completed')
                            <form method="POST" action="{{ route('owner.orders.status', $order) }}" onsubmit="return confirm('Cancel order {{ $order->order_code }} and restore stock?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn-danger min-h-[38px] py-1.5 px-3 text-xs">Cancel</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-[var(--soft)] text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                    </svg>
                </div>
                <p class="font-semibold text-sm">No pickup orders yet</p>
                <p class="text-xs text-muted mt-1">When members order supplements from their app for gym self-pickup, they appear here.</p>
            </div>
        @endforelse
    </div>
@else
    <!-- Online Payment Flat Discount Offer Card (Right on Product Add page) -->
    <div class="card p-4 sm:p-5 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full badge-green mb-1.5">
                Online Payment Offer
            </div>
            <h2 class="font-bold text-sm sm:text-base">Flat Discount for Pay Now (UPI)</h2>
            <p class="text-xs text-muted mt-0.5">Members automatically get this flat discount when paying online instead of Pay at Reception. Set <strong>0</strong> to disable.</p>
        </div>
        <form method="POST" action="{{ route('owner.products.offer') }}" class="flex items-center gap-2 flex-shrink-0 w-full md:w-auto">
            @csrf
            <div class="relative flex-1 md:w-40">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-muted">₹</span>
                <input type="number" name="online_discount_flat" min="0" step="1" value="{{ old('online_discount_flat', (float) ($owner->online_discount_flat ?? 0)) }}" class="input-gb pl-7 font-bold" placeholder="100" aria-label="Online payment flat discount">
            </div>
            <button type="submit" class="btn-primary px-5 flex-shrink-0">Save Offer</button>
        </form>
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
                <div>
                    <label class="block text-xs font-medium text-muted mb-1">Description (shown in Quick View)</label>
                    <textarea name="description" rows="2" class="input-gb text-sm min-h-[68px]" placeholder="24g protein per scoop, 60 servings, chocolate fudge flavor..."></textarea>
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
                    <div class="h-48 w-full bg-white dark:bg-[#182b43] flex items-center justify-center p-2.5 overflow-hidden border-b border-[var(--line)]">
                        @if($p->imagePublicUrl())
                            <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="max-w-full max-h-full w-auto h-auto object-contain">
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
                        @if($p->description)
                            <p class="text-xs text-muted mt-1 line-clamp-2">{{ $p->description }}</p>
                        @endif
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
@endif
@endsection

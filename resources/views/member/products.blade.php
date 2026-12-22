@extends('layouts.app', ['portal' => 'member'])
@section('title', 'Gym Store — BodyMaxxing')
@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
#pSheet{position:fixed;inset:auto 0 0 0;margin:0 auto;width:100%;max-width:500px;height:70vh;max-height:70vh;border:0;border-radius:26px 26px 0 0;padding:0;background:var(--card);color:var(--ink);box-shadow:0 -12px 40px rgba(15,31,51,.28);overflow:hidden}
#pSheet[open]{display:flex;flex-direction:column;animation:pSheetUp .28s cubic-bezier(.22,1,.36,1)}
#pSheet::backdrop{background:rgba(9,21,36,.58);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
@keyframes pSheetUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
</style>
@endpush

@section('content')
@php $offer = (float) ($gym?->online_discount_flat ?? 0); @endphp
<div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $gym?->gym_name ?? 'Gym' }} Store</h1>
        <p class="text-sm text-muted mt-1">Order online &amp; pick up directly from reception.</p>
    </div>
    @if($offer > 0)
        <span class="inline-flex items-center px-3 py-1.5 rounded-full badge-green text-xs font-bold w-fit">
            Flat ₹{{ number_format($offer) }} OFF on Pay Now (UPI)
        </span>
    @endif
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 mb-8">
    @php
        $typeLabels = ['ready-to-sell' => 'In Stock', 'prebooking' => 'Prebook', 'pt-package' => 'PT Plan'];
    @endphp
    @forelse($products as $p)
        @php $isOut = $p->type === 'ready-to-sell' && $p->quantity <= 0; @endphp
        <div role="button" tabindex="0" onclick="openStandaloneProduct('{{ $p->id }}')" class="card overflow-hidden flex flex-col text-left hover:border-[var(--o)] transition group cursor-pointer">
            <div class="h-44 sm:h-52 w-full flex-shrink-0 bg-white dark:bg-[#182b43] flex items-center justify-center p-2.5 overflow-hidden border-b border-[var(--line)]">
                @if($p->imagePublicUrl())
                    <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="max-w-full max-h-full w-auto h-auto object-contain group-hover:scale-[1.03] transition">
                @else
                    <span class="text-4xl">🛍️</span>
                @endif
            </div>
            <div class="p-3 sm:p-4 flex-1 flex flex-col w-full">
                <span class="text-[10px] uppercase tracking-wider text-[var(--o)] font-bold">{{ $typeLabels[$p->type] ?? $p->type }}</span>
                <h2 class="font-bold text-sm sm:text-base mt-0.5 leading-snug line-clamp-2">{{ $p->name }}</h2>
                <div class="text-lg sm:text-xl font-extrabold text-[var(--o)] mt-1">₹{{ number_format($p->price) }}</div>
                <span class="mt-2.5 w-full text-center text-xs font-bold py-2 px-3 rounded-xl {{ $isOut ? 'bg-[var(--soft)] text-muted' : 'bg-[var(--o)] text-white' }}">
                    {{ $isOut ? 'Sold Out' : 'Buy Now' }}
                </span>
            </div>
        </div>
    @empty
        <div class="col-span-2 lg:col-span-3 card p-10 text-center text-muted text-sm">No products available right now.</div>
    @endforelse
</div>

<div class="card p-5">
    <h2 class="font-bold text-base mb-3">My Pickup Orders</h2>
    <div id="orders-list" class="space-y-2.5"></div>
</div>

<!-- 70vh Bottom-to-Top Quick-View & Checkout Sheet -->
<dialog id="pSheet" aria-label="Product quick view and checkout"></dialog>
@endsection

@push('scripts')
<script>
const STORE_PRODUCTS = @json($productsJson);
let STORE_ORDERS = @json($ordersJson);
const STORE_GYM = {
    name: @json($gym?->gym_name ?? 'Your Gym'),
    upiId: @json($gym?->upi_id ?? ''),
    onlineDiscountFlat: @json((float) ($gym?->online_discount_flat ?? 0)),
};
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const typeLabel = t => ({ 'ready-to-sell': 'In Stock', 'prebooking': 'Prebooking', 'pt-package': 'PT Package' }[t] || t);
const statusBadge = s => ({ pending: 'badge-amber', ready: 'badge-lime', completed: 'badge-green', cancelled: 'badge-red' }[s] || '');

let ps = { product: null, variantLabel: '', unitPrice: 0, step: 'view', paymentMethod: 'pay_at_gym', busy: false, lastOrder: null, lastUpiLink: null };

function renderOrdersList() {
    const el = document.getElementById('orders-list');
    if (!STORE_ORDERS.length) {
        el.innerHTML = '<div class="text-sm text-muted py-4 text-center">No pickup orders yet. Tap any product to order.</div>';
        return;
    }
    el.innerHTML = STORE_ORDERS.map(o => `
        <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-mono text-xs font-extrabold px-2.5 py-0.5 rounded-lg bg-[var(--card)] border border-[var(--line)]">${esc(o.orderCode)}</span>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full ${statusBadge(o.status)}">${esc(o.statusLabel)}</span>
                </div>
                <div class="font-bold text-sm mt-1">${esc(o.productName)}${o.variantLabel ? ` <span class="text-xs text-muted font-normal">(${esc(o.variantLabel)})</span>` : ''}</div>
                <div class="text-xs text-muted">Self-Pickup · ${o.paymentMethod === 'upi' ? 'Pay Now (UPI)' : 'Pay at Reception'}${o.discountAmount > 0 ? ` · Saved ₹${Math.round(o.discountAmount)}` : ''} · ${esc(o.createdAt || '')}</div>
            </div>
            <div class="text-lg font-extrabold text-[var(--o)]">₹${Math.round(o.totalAmount).toLocaleString()}</div>
        </div>`).join('');
}

function openStandaloneProduct(id) {
    const p = STORE_PRODUCTS.find(x => String(x.id) === String(id));
    if (!p) return;
    const vars = Array.isArray(p.variants) ? p.variants : [];
    ps = {
        product: p,
        variantLabel: vars[0]?.size || '',
        unitPrice: vars.length ? +vars[0].price : +p.price,
        step: 'view',
        paymentMethod: STORE_GYM.upiId ? 'upi' : 'pay_at_gym',
        busy: false, lastOrder: null, lastUpiLink: null,
    };
    renderSheet();
    const dlg = document.getElementById('pSheet');
    if (!dlg.open) dlg.showModal();
}

function renderSheet() {
    const dlg = document.getElementById('pSheet');
    const p = ps.product;
    if (!p) return;
    const subtotal = +ps.unitPrice;
    const upiDiscount = STORE_GYM.upiId ? Math.min(subtotal, Math.max(0, +STORE_GYM.onlineDiscountFlat || 0)) : 0;
    const upiFinal = Math.max(0, +(subtotal - upiDiscount).toFixed(2));
    const payable = ps.paymentMethod === 'upi' ? upiFinal : subtotal;
    const out = p.type === 'ready-to-sell' && (+p.quantity || 0) <= 0;
    const vars = Array.isArray(p.variants) ? p.variants : [];

    if (ps.step === 'view') {
        dlg.innerHTML = `
            <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
            <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
                <b class="text-sm">Quick View</b>
                <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                <div class="h-56 w-full flex-shrink-0 rounded-2xl overflow-hidden bg-white dark:bg-[#182b43] border border-[var(--line)] flex items-center justify-center p-3">
                    ${p.imageUrl ? `<img src="${esc(p.imageUrl)}" class="max-w-full max-h-full w-auto h-auto object-contain">` : '<span class="text-5xl">🛍️</span>'}
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full badge-lime">${esc(typeLabel(p.type))}</span>
                    ${p.type === 'pt-package' ? `<span class="text-[11px] px-2.5 py-0.5 rounded-full bg-[var(--soft)] border border-[var(--line)]">${p.ptSessions || 0} sessions</span>` : ''}
                    ${upiDiscount > 0 ? `<span class="text-[11px] px-2.5 py-0.5 rounded-full badge-green">Pay online &amp; save ₹${Math.round(upiDiscount)}</span>` : ''}
                </div>
                <div>
                    <h2 class="text-xl font-extrabold leading-tight">${esc(p.name)}</h2>
                    <div class="text-2xl font-extrabold text-[var(--o)] mt-1">₹${Math.round(subtotal).toLocaleString()}</div>
                </div>
                ${vars.length ? `<div class="flex flex-wrap gap-2">${vars.map(v => `<button type="button" onclick="ps.variantLabel='${esc(v.size)}';ps.unitPrice=${+v.price};renderSheet()" class="text-xs px-3 py-1.5 rounded-xl border ${ps.variantLabel === v.size ? 'bg-[var(--o)] text-white border-[var(--o)]' : 'bg-[var(--card)] border-[var(--line)]'}">${esc(v.size)} · ₹${Math.round(v.price)}</button>`).join('')}</div>` : ''}
            </div>
            <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex items-center gap-3 flex-shrink-0">
                <div><div class="text-[11px] text-muted">Price</div><div class="text-lg font-extrabold text-[var(--o)]">₹${Math.round(subtotal).toLocaleString()}</div></div>
                <button type="button" ${out ? 'disabled' : ''} onclick="ps.step='checkout';renderSheet()" class="btn-primary flex-1">${out ? 'Sold Out' : 'Checkout →'}</button>
            </div>`;
        return;
    }

    if (ps.step === 'checkout') {
        dlg.innerHTML = `
            <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
            <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
                <b class="text-sm">Select Payment</b>
                <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 flex items-center gap-3 text-sm">
                    ${p.imageUrl ? `<img src="${esc(p.imageUrl)}" class="w-12 h-12 rounded-xl object-contain bg-white p-1 border border-[var(--line)] flex-shrink-0">` : '<span class="text-2xl">🛍️</span>'}
                    <div class="flex-1 min-w-0"><b class="block truncate">${esc(p.name)}</b><span class="text-xs text-muted">Self-Pickup · ${esc(STORE_GYM.name)}</span></div>
                    <b class="text-[var(--o)]">₹${Math.round(subtotal).toLocaleString()}</b>
                </div>
                <div class="space-y-2.5">
                    ${STORE_GYM.upiId ? `
                    <button type="button" onclick="ps.paymentMethod='upi';renderSheet()" class="w-full text-left rounded-2xl p-3.5 border-2 transition ${ps.paymentMethod === 'upi' ? 'border-[var(--o)] bg-[var(--o)]/5' : 'border-[var(--line)]'}">
                        <div class="flex items-center justify-between gap-2"><b class="text-sm">Pay Now (UPI)</b><b class="text-[var(--o)]">₹${Math.round(upiFinal).toLocaleString()}</b></div>
                        <div class="text-xs text-muted mt-0.5">Opens your UPI app to pay directly</div>
                        ${upiDiscount > 0 ? `<span class="inline-block mt-1.5 text-[11px] px-2.5 py-0.5 rounded-full badge-green">Flat ₹${Math.round(upiDiscount)} Online Discount</span>` : ''}
                    </button>` : ''}
                    <button type="button" onclick="ps.paymentMethod='pay_at_gym';renderSheet()" class="w-full text-left rounded-2xl p-3.5 border-2 transition ${ps.paymentMethod === 'pay_at_gym' ? 'border-[var(--o)] bg-[var(--o)]/5' : 'border-[var(--line)]'}">
                        <div class="flex items-center justify-between gap-2"><b class="text-sm">Pay at Reception</b><b>₹${Math.round(subtotal).toLocaleString()}</b></div>
                        <div class="text-xs text-muted mt-0.5">Place order now &amp; pay when picking up</div>
                    </button>
                </div>
            </div>
            <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex items-center gap-2 flex-shrink-0">
                <button type="button" onclick="ps.step='view';renderSheet()" class="btn-secondary">← Back</button>
                <button type="button" ${ps.busy ? 'disabled' : ''} onclick="submitStandaloneOrder()" class="btn-primary flex-1">${ps.busy ? 'Confirming…' : `Confirm Order · ₹${Math.round(payable).toLocaleString()}`}</button>
            </div>`;
        return;
    }

    const o = ps.lastOrder;
    dlg.innerHTML = `
        <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
        <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
            <b class="text-sm">Pickup Code</b>
            <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-4 text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-2xl badge-green flex items-center justify-center text-2xl font-bold">✓</div>
            <h2 class="text-xl font-extrabold">Order Confirmed!</h2>
            <p class="text-xs text-muted">Show this code at <b>${esc(STORE_GYM.name)}</b> reception to pick up.</p>
            <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-4">
                <div class="text-[11px] uppercase tracking-wider text-muted font-bold">Your Pickup Code</div>
                <div class="font-mono text-3xl font-extrabold text-[var(--o)] tracking-wider mt-1">${esc(o.orderCode)}</div>
            </div>
            <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 text-left text-xs space-y-1">
                <div class="flex justify-between"><span>Item</span><b>${esc(o.productName)}</b></div>
                ${o.discountAmount > 0 ? `<div class="flex justify-between"><span>Online Discount</span><b class="text-emerald-600">− ₹${Math.round(o.discountAmount)}</b></div>` : ''}
                <div class="flex justify-between"><span>Total</span><b class="text-[var(--o)]">₹${Math.round(o.totalAmount)}</b></div>
                <div class="flex justify-between"><span>Payment</span><b>${o.paymentMethod === 'upi' ? 'Pay Now (UPI)' : 'Pay at Reception'}</b></div>
            </div>
            ${o.paymentMethod === 'upi' && ps.lastUpiLink ? `<a href="${ps.lastUpiLink}" class="btn-primary w-full">Retry UPI Payment · ₹${Math.round(o.totalAmount)}</a>` : ''}
        </div>
        <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex-shrink-0">
            <button type="button" onclick="document.getElementById('pSheet').close()" class="btn-primary w-full">Done</button>
        </div>`;
}

async function submitStandaloneOrder() {
    if (ps.busy || !ps.product) return;
    ps.busy = true; renderSheet();
    try {
        const res = await fetch('/member/orders', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({
                product_id: +ps.product.id,
                quantity: 1,
                variant_label: ps.variantLabel || null,
                payment_method: ps.paymentMethod,
            })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Could not place order.');
        ps.lastOrder = data.order;
        ps.lastUpiLink = data.upiLink || null;
        STORE_ORDERS.unshift(data.order);
        const prod = STORE_PRODUCTS.find(x => String(x.id) === String(ps.product.id));
        if (prod && prod.type === 'ready-to-sell') prod.quantity = Math.max(0, (+prod.quantity || 0) - 1);
        renderOrdersList();
        ps.step = 'done'; ps.busy = false; renderSheet();
        if (ps.paymentMethod === 'upi' && data.upiLink) {
            setTimeout(() => { window.location.href = data.upiLink; }, 120);
        }
    } catch (e) {
        ps.busy = false; renderSheet(); alert(e.message);
    }
}

document.getElementById('pSheet').addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });
renderOrdersList();
</script>
@endpush

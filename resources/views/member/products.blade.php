@extends('layouts.app', ['portal' => 'member'])
@section('title', 'Gym Store — BodyMaxxing')
@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
#pSheet{position:fixed;inset:auto 0 0 0;margin:0 auto;width:100%;max-width:520px;height:70vh;max-height:70vh;border:0;border-radius:26px 26px 0 0;padding:0;background:var(--card);color:var(--ink);box-shadow:0 -12px 40px rgba(15,31,51,.28);overflow:hidden}
#pSheet[open]{display:flex;flex-direction:column;animation:pSheetUp .28s cubic-bezier(.22,1,.36,1)}
#pSheet::backdrop{background:rgba(9,21,36,.58);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
@keyframes pSheetUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
</style>
@endpush

@section('content')
<div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div>
        <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full badge-lime mb-2">
            Free Self-Pickup
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $gym?->gym_name ?? 'Gym' }} Store</h1>
        <p class="text-sm text-muted mt-1">Order supplements &amp; PT packages online — collect directly from reception.</p>
    </div>

    @if($gym && ($gym->upi_id || $gym->upi_qr_url))
        <div class="card p-3.5 flex items-center gap-3.5 w-fit">
            @if($gym->upi_qr_url)
                <img src="{{ url($gym->upi_qr_url) }}" alt="Gym UPI QR" class="w-14 h-14 bg-white rounded-xl p-1 border border-[var(--line)] object-contain">
            @endif
            <div class="text-sm">
                <div class="text-[11px] font-medium text-muted">Gym UPI ID</div>
                @if($gym->upi_id)
                    <div class="font-mono font-bold text-[var(--o)] text-xs sm:text-sm">{{ $gym->upi_id }}</div>
                    <button type="button" onclick="copyText('{{ $gym->upi_id }}', this)" class="text-xs font-semibold underline text-muted mt-0.5">Copy UPI ID</button>
                @endif
            </div>
        </div>
    @endif
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @php
        $typeLabels = ['ready-to-sell' => 'In Stock', 'prebooking' => 'Prebook', 'pt-package' => 'PT Plan'];
    @endphp
    @forelse($products as $p)
        @php $isOut = $p->type === 'ready-to-sell' && $p->quantity <= 0; @endphp
        <button type="button" onclick="openStandaloneProduct('{{ $p->id }}')" class="card overflow-hidden flex flex-col text-left hover:border-[var(--o)] transition group">
            <div class="aspect-[16/10] w-full bg-[var(--soft)] flex items-center justify-center overflow-hidden border-b border-[var(--line)]">
                @if($p->imagePublicUrl())
                    <img src="{{ $p->imagePublicUrl() }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-[1.03] transition">
                @else
                    <span class="text-3xl">🛍️</span>
                @endif
            </div>
            <div class="p-4 flex-1 flex flex-col w-full">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] uppercase tracking-wider text-[var(--o)] font-bold">{{ $typeLabels[$p->type] ?? $p->type }}</span>
                    <span class="text-[11px] font-medium text-muted">
                        @if($p->type === 'pt-package') {{ $p->pt_sessions }} sessions @elseif($isOut) Out of stock @elseif($p->type === 'prebooking') Pre-order @else {{ $p->quantity }} left @endif
                    </span>
                </div>
                <h2 class="font-bold text-base mt-1 leading-snug">{{ $p->name }}</h2>
                <div class="text-xl font-extrabold text-[var(--o)] mt-1">₹{{ number_format($p->price) }}</div>
                <span class="mt-3 w-full text-center text-xs font-bold py-2.5 px-3 rounded-xl {{ $isOut ? 'bg-[var(--soft)] text-muted' : 'bg-[var(--o)] text-white' }}">
                    {{ $isOut ? 'Sold Out' : 'Quick View · Buy' }}
                </span>
            </div>
        </button>
    @empty
        <div class="sm:col-span-2 lg:col-span-3 card p-10 text-center text-muted text-sm">No products available right now.</div>
    @endforelse
</div>

<div class="card p-5">
    <h2 class="font-bold text-base mb-3">My Pickup Orders</h2>
    <div id="orders-list" class="space-y-2.5"></div>
</div>

<!-- 70vh Bottom-to-Top Quick-View & Self-Pickup Checkout Sheet -->
<dialog id="pSheet" aria-label="Product quick view and checkout"></dialog>
@endsection

@push('scripts')
<script>
const STORE_PRODUCTS = @json($productsJson);
let STORE_ORDERS = @json($ordersJson);
const STORE_GYM = {
    name: @json($gym?->gym_name ?? 'Your Gym'),
    upiId: @json($gym?->upi_id ?? ''),
    upiQrUrl: @json($gym?->upi_qr_url ? url($gym->upi_qr_url) : ''),
};
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const typeLabel = t => ({ 'ready-to-sell': 'In Stock', 'prebooking': 'Prebooking', 'pt-package': 'PT Package' }[t] || t);
const statusBadge = s => ({ pending: 'badge-amber', ready: 'badge-lime', completed: 'badge-green', cancelled: 'badge-red' }[s] || '');

let ps = { product: null, qty: 1, variantLabel: '', unitPrice: 0, step: 'view', paymentMethod: 'pay_at_gym', utr: '', notes: '', busy: false, lastOrder: null, lastUpiLink: null };

function renderOrdersList() {
    const el = document.getElementById('orders-list');
    if (!STORE_ORDERS.length) {
        el.innerHTML = '<div class="text-sm text-muted py-4 text-center">No pickup orders yet. Tap any product to order for self-pickup.</div>';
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
                <div class="text-xs text-muted">Qty ${o.quantity} · Self-Pickup · ${o.paymentMethod === 'upi' ? 'Gym UPI' : 'Pay at Desk'} · ${esc(o.createdAt || '')}</div>
            </div>
            <div class="text-lg font-extrabold text-[var(--o)]">₹${Math.round(o.totalAmount).toLocaleString()}</div>
        </div>`).join('');
}

function openStandaloneProduct(id) {
    const p = STORE_PRODUCTS.find(x => String(x.id) === String(id));
    if (!p) return;
    const vars = Array.isArray(p.variants) ? p.variants : [];
    ps = {
        product: p, qty: 1,
        variantLabel: vars[0]?.size || '',
        unitPrice: vars.length ? +vars[0].price : +p.price,
        step: 'view',
        paymentMethod: (STORE_GYM.upiId || STORE_GYM.upiQrUrl) ? 'upi' : 'pay_at_gym',
        utr: '', notes: '', busy: false, lastOrder: null, lastUpiLink: null,
    };
    renderSheet();
    const dlg = document.getElementById('pSheet');
    if (!dlg.open) dlg.showModal();
}

function renderSheet() {
    const dlg = document.getElementById('pSheet');
    const p = ps.product;
    if (!p) return;
    const total = +(ps.unitPrice * ps.qty).toFixed(2);
    const out = p.type === 'ready-to-sell' && (+p.quantity || 0) <= 0;
    const vars = Array.isArray(p.variants) ? p.variants : [];
    const upiLink = STORE_GYM.upiId ? `upi://pay?pa=${encodeURIComponent(STORE_GYM.upiId)}&pn=${encodeURIComponent(STORE_GYM.name)}&am=${total.toFixed(2)}&cu=INR&tn=${encodeURIComponent('Pickup - ' + p.name)}` : '';

    if (ps.step === 'view') {
        dlg.innerHTML = `
            <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
            <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
                <b class="text-sm">Product Quick View</b>
                <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                <div class="aspect-[16/9] max-h-48 w-full rounded-2xl overflow-hidden bg-[var(--soft)] border border-[var(--line)] flex items-center justify-center">
                    ${p.imageUrl ? `<img src="${esc(p.imageUrl)}" class="w-full h-full object-cover">` : '<span class="text-4xl">🛍️</span>'}
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full badge-lime">${esc(typeLabel(p.type))}</span>
                    ${p.type === 'pt-package' ? `<span class="text-[11px] px-2.5 py-0.5 rounded-full bg-[var(--soft)] border border-[var(--line)]">${p.ptSessions || 0} sessions</span>` : (out ? '<span class="text-[11px] px-2.5 py-0.5 rounded-full badge-red">Out of stock</span>' : `<span class="text-[11px] px-2.5 py-0.5 rounded-full badge-green">${p.quantity} left in gym</span>`)}
                </div>
                <div>
                    <h2 class="text-xl font-extrabold leading-tight">${esc(p.name)}</h2>
                    <div class="text-2xl font-extrabold text-[var(--o)] mt-1">₹${Math.round(ps.unitPrice).toLocaleString()}</div>
                    <p class="text-xs text-muted mt-1.5 leading-relaxed">${esc(p.description || `Available for free self-pickup at ${STORE_GYM.name} reception desk.`)}</p>
                </div>
                ${vars.length ? `<div><div class="text-xs font-semibold mb-1.5">Size / Variant</div><div class="flex flex-wrap gap-2">${vars.map((v, i) => `<button type="button" onclick="ps.variantLabel='${esc(v.size)}';ps.unitPrice=${+v.price};renderSheet()" class="text-xs px-3 py-1.5 rounded-xl border ${ps.variantLabel === v.size ? 'bg-[var(--o)] text-white border-[var(--o)]' : 'bg-[var(--card)] border-[var(--line)]'}">${esc(v.size)} · ₹${Math.round(v.price)}</button>`).join('')}</div></div>` : ''}
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 flex items-center justify-between">
                    <div class="text-xs"><b class="block">Quantity</b><span class="text-muted">${p.type === 'ready-to-sell' ? `Max ${p.quantity}` : 'Select qty'}</span></div>
                    <div class="flex items-center gap-2 bg-[var(--card)] border border-[var(--line)] rounded-xl p-1">
                        <button type="button" onclick="ps.qty=Math.max(1,ps.qty-1);renderSheet()" class="w-8 h-8 rounded-lg bg-[var(--soft)] font-bold">−</button>
                        <span class="w-7 text-center font-extrabold text-sm">${ps.qty}</span>
                        <button type="button" onclick="ps.qty=Math.min(${p.type === 'ready-to-sell' ? Math.max(1, +p.quantity) : 20},ps.qty+1);renderSheet()" class="w-8 h-8 rounded-lg bg-[var(--soft)] font-bold">+</button>
                    </div>
                </div>
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 text-xs">
                    <b>Free Self-Pickup from Gym:</b> Collect at <b>${esc(STORE_GYM.name)}</b> reception with your pickup code.
                </div>
            </div>
            <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex items-center gap-3 flex-shrink-0">
                <div><div class="text-[11px] text-muted">Total</div><div class="text-lg font-extrabold text-[var(--o)]">₹${Math.round(total).toLocaleString()}</div></div>
                <button type="button" ${out ? 'disabled' : ''} onclick="ps.step='checkout';renderSheet()" class="btn-primary flex-1">${out ? 'Out of Stock' : 'Checkout · Self-Pickup →'}</button>
            </div>`;
        return;
    }

    if (ps.step === 'checkout') {
        dlg.innerHTML = `
            <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
            <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
                <b class="text-sm">Self-Pickup Checkout</b>
                <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-3">
                <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 flex items-center justify-between gap-2 text-sm">
                    <div class="min-w-0"><b class="block truncate">${esc(p.name)}</b><span class="text-xs text-muted">Qty ${ps.qty} × ₹${Math.round(ps.unitPrice)} · Free Self-Pickup</span></div>
                    <b class="text-[var(--o)]">₹${Math.round(total).toLocaleString()}</b>
                </div>
                <div class="space-y-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-muted">Payment Method</div>
                    ${(STORE_GYM.upiId || STORE_GYM.upiQrUrl) ? `<button type="button" onclick="ps.paymentMethod='upi';renderSheet()" class="w-full text-left rounded-2xl p-3 border ${ps.paymentMethod === 'upi' ? 'border-[var(--o)] bg-[var(--o)]/5' : 'border-[var(--line)]'}"><b class="text-sm">Pay via Gym UPI</b><div class="text-xs text-muted">Scan QR or open UPI app</div></button>` : ''}
                    <button type="button" onclick="ps.paymentMethod='pay_at_gym';renderSheet()" class="w-full text-left rounded-2xl p-3 border ${ps.paymentMethod === 'pay_at_gym' ? 'border-[var(--o)] bg-[var(--o)]/5' : 'border-[var(--line)]'}"><b class="text-sm">Pay at Gym Reception</b><div class="text-xs text-muted">Reserve now, pay during pickup</div></button>
                </div>
                ${ps.paymentMethod === 'upi' && (STORE_GYM.upiId || STORE_GYM.upiQrUrl) ? `
                    <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-3 text-center space-y-2">
                        ${STORE_GYM.upiQrUrl ? `<img src="${esc(STORE_GYM.upiQrUrl)}" class="w-28 h-28 bg-white rounded-xl p-1 mx-auto object-contain">` : ''}
                        ${STORE_GYM.upiId ? `<div class="font-mono text-xs font-bold">${esc(STORE_GYM.upiId)}</div>` : ''}
                        ${upiLink ? `<a href="${upiLink}" class="btn-primary text-xs py-2 px-4 min-h-0">Open UPI App · ₹${Math.round(total)}</a>` : ''}
                        <input id="st-utr" value="${esc(ps.utr)}" oninput="ps.utr=this.value" placeholder="UTR / Ref ID (optional)" class="input-gb text-xs">
                    </div>` : ''}
                <input id="st-notes" value="${esc(ps.notes)}" oninput="ps.notes=this.value" placeholder="Pickup note (optional)" class="input-gb text-xs">
            </div>
            <div class="px-5 py-3 border-t border-[var(--line)] bg-[var(--card)] flex items-center gap-2 flex-shrink-0">
                <button type="button" onclick="ps.step='view';renderSheet()" class="btn-secondary">← Back</button>
                <button type="button" ${ps.busy ? 'disabled' : ''} onclick="submitStandaloneOrder()" class="btn-primary flex-1">${ps.busy ? 'Placing…' : `Confirm Order · ₹${Math.round(total)}`}</button>
            </div>`;
        return;
    }

    const o = ps.lastOrder;
    dlg.innerHTML = `
        <div class="w-10 h-1 rounded-full bg-[var(--line)] mx-auto mt-2.5 mb-1 flex-shrink-0"></div>
        <div class="flex items-center justify-between px-5 py-2.5 border-b border-[var(--line)] flex-shrink-0">
            <b class="text-sm">Order Confirmed</b>
            <button type="button" onclick="document.getElementById('pSheet').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-5 text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-2xl badge-green flex items-center justify-center text-2xl font-bold">✓</div>
            <h2 class="text-xl font-extrabold">Pickup Order Placed!</h2>
            <p class="text-xs text-muted">Show this code at <b>${esc(STORE_GYM.name)}</b> reception to collect your item.</p>
            <div class="rounded-2xl bg-[var(--soft)] border border-[var(--line)] p-4">
                <div class="text-[11px] uppercase tracking-wider text-muted font-bold">Pickup Code</div>
                <div class="font-mono text-3xl font-extrabold text-[var(--o)] tracking-wider mt-1">${esc(o.orderCode)}</div>
            </div>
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
                product_id: +ps.product.id, quantity: ps.qty, variant_label: ps.variantLabel || null,
                payment_method: ps.paymentMethod, utr_number: ps.utr || null, notes: ps.notes || null,
            })
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Could not place order.');
        ps.lastOrder = data.order;
        STORE_ORDERS.unshift(data.order);
        const prod = STORE_PRODUCTS.find(x => String(x.id) === String(ps.product.id));
        if (prod && prod.type === 'ready-to-sell') prod.quantity = Math.max(0, (+prod.quantity || 0) - ps.qty);
        renderOrdersList();
        ps.step = 'done'; ps.busy = false; renderSheet();
    } catch (e) {
        ps.busy = false; renderSheet(); alert(e.message);
    }
}

document.getElementById('pSheet').addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });
renderOrdersList();
</script>
@endpush

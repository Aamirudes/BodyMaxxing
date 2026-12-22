@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Analytics — BodyMaxxing')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold tracking-tight">Gym Analytics</h1>
    <p class="text-sm text-muted mt-1">Revenue growth, peak hours, retention, and absentee alerts.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bento-orange p-5">
        <div class="text-xs opacity-90 font-semibold">Monthly Revenue</div>
        <div class="text-2xl font-extrabold mt-1">₹{{ number_format($stats['monthlyRevenue']) }}</div>
        <div class="text-xs opacity-85 mt-1">{{ $stats['momGrowth'] >= 0 ? '+' : '' }}{{ $stats['momGrowth'] }}% MoM</div>
    </div>
    <div class="bento-blue p-5">
        <div class="text-xs opacity-90 font-semibold">Lifetime Revenue</div>
        <div class="text-2xl font-extrabold mt-1">₹{{ number_format($stats['lifetimeRevenue']) }}</div>
    </div>
    <div class="bento-lime p-5">
        <div class="text-xs opacity-75 font-bold">ARPU / LTV</div>
        <div class="text-lg font-extrabold mt-1">₹{{ number_format($stats['arpu']) }} / ₹{{ number_format($stats['ltv']) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted font-semibold">Churn / PT Util.</div>
        <div class="text-lg font-extrabold mt-1">{{ $stats['churnRate'] }}% / {{ $stats['ptUtilization'] }}%</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mb-6">
    <div class="card p-6">
        <h2 class="font-bold mb-4">6-Month Revenue</h2>
        <canvas id="revenueChart" height="190"></canvas>
    </div>
    <div class="card p-6">
        <h2 class="font-bold mb-4">Peak Check-in Hours (Last 30 Days)</h2>
        <canvas id="peakChart" height="190"></canvas>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Upcoming Renewals (Next 7 Days)</h2>
        <div class="space-y-2.5">
            @forelse($stats['upcomingRenewals'] as $r)
                @php
                    $wa = preg_replace('/[^0-9]/', '', $r['mobile']);
                    $exp = \Carbon\Carbon::parse($r['expiryDate'])->format('d M');
                    $msg = urlencode("Hi {$r['name']}, just a quick heads-up that your gym membership is expiring soon on {$exp}. You can easily renew via UPI or at the front desk!");
                @endphp
                <div class="flex items-center justify-between py-2 border-b border-[var(--line)] last:border-0 text-sm">
                    <div>
                        <div class="font-semibold">{{ $r['name'] }}</div>
                        <div class="text-xs text-muted">Expires {{ $exp }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="text-xs text-[var(--o)] font-semibold underline">Remind on WhatsApp</a>
                </div>
            @empty
                <p class="text-sm text-muted">No renewals due in the next 7 days.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-6">
        <h2 class="font-bold text-lg mb-4">Absentee Alerts (7+ Days Away)</h2>
        <div class="space-y-2.5">
            @forelse($stats['absenteeMembers'] as $a)
                @php
                    $wa = preg_replace('/[^0-9]/', '', $a['mobile']);
                    $msg = urlencode("Hi {$a['name']}, we missed seeing you at {$owner->gym_name} this week! Hope to see you back soon!");
                @endphp
                <div class="flex items-center justify-between py-2 border-b border-[var(--line)] last:border-0 text-sm">
                    <div>
                        <div class="font-semibold">{{ $a['name'] }}</div>
                        <div class="text-xs text-muted">{{ $a['mobile'] }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="text-xs text-[var(--o)] font-semibold underline">Check in (WhatsApp)</a>
                </div>
            @empty
                <p class="text-sm text-muted">All active members have checked in recently!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isDark = document.body.classList.contains('dark');
const tickColor = isDark ? '#a9bdd4' : '#47596f';
const gridColor = isDark ? 'rgba(255,255,255,.1)' : 'rgba(15,31,51,.08)';
const accent = getComputedStyle(document.documentElement).getPropertyValue('--o').trim() || '#e8590c';

const revData = @json($stats['revenueData']);
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: revData.map(d => d.month + ' ' + String(d.year).slice(-2)),
        datasets: [{ label: 'Revenue (₹)', data: revData.map(d => d.revenue), backgroundColor: accent, borderRadius: 10 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { x: { ticks: { color: tickColor }, grid: { display: false } }, y: { ticks: { color: tickColor }, grid: { color: gridColor } } } }
});

const peakData = @json($stats['peakHours']);
new Chart(document.getElementById('peakChart'), {
    type: 'line',
    data: {
        labels: peakData.map(d => d.hour + ':00'),
        datasets: [{ label: 'Check-ins', data: peakData.map(d => d.count), borderColor: '#0b55e0', backgroundColor: 'rgba(47,134,255,0.18)', fill: true, tension: 0.35 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { x: { ticks: { color: tickColor }, grid: { display: false } }, y: { ticks: { color: tickColor, stepSize: 1 }, grid: { color: gridColor } } } }
});
</script>
@endpush

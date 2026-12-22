@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Analytics — BodyMaxxing')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Analytics</h1>
    <p class="text-sm text-muted mt-0.5">Revenue growth, peak hours, retention, and absentee alerts.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
    <div class="bento-orange p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-85 font-semibold">Monthly Revenue</div>
        <div class="text-xl sm:text-2xl font-extrabold mt-1.5">₹{{ number_format($stats['monthlyRevenue']) }}</div>
        <div class="text-[11px] opacity-85 mt-1">{{ $stats['momGrowth'] >= 0 ? '+' : '' }}{{ $stats['momGrowth'] }}% MoM</div>
    </div>
    <div class="bento-blue p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-85 font-semibold">Lifetime Revenue</div>
        <div class="text-xl sm:text-2xl font-extrabold mt-1.5">₹{{ number_format($stats['lifetimeRevenue']) }}</div>
    </div>
    <div class="bento-lime p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider opacity-75 font-bold">ARPU / LTV</div>
        <div class="text-base sm:text-lg font-extrabold mt-1.5">₹{{ number_format($stats['arpu']) }} / ₹{{ number_format($stats['ltv']) }}</div>
    </div>
    <div class="card p-4 sm:p-5">
        <div class="text-[11px] uppercase tracking-wider text-muted font-semibold">Churn / PT Util.</div>
        <div class="text-base sm:text-lg font-extrabold mt-1.5">{{ $stats['churnRate'] }}% / {{ $stats['ptUtilization'] }}%</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-5 mb-5">
    <div class="card p-5">
        <h2 class="font-bold text-sm mb-3">6-Month Revenue</h2>
        <div class="relative h-56"><canvas id="revenueChart"></canvas></div>
    </div>
    <div class="card p-5">
        <h2 class="font-bold text-sm mb-3">Peak Check-in Hours (Last 30 Days)</h2>
        <div class="relative h-56"><canvas id="peakChart"></canvas></div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-5">
    <div class="card p-5">
        <h2 class="font-bold text-base mb-3">Upcoming Renewals (7 Days)</h2>
        <div class="divide-y divide-[var(--line)]">
            @forelse($stats['upcomingRenewals'] as $r)
                @php
                    $wa = preg_replace('/[^0-9]/', '', $r['mobile']);
                    $exp = \Carbon\Carbon::parse($r['expiryDate'])->format('d M');
                    $msg = urlencode("Hi {$r['name']}, just a quick heads-up that your gym membership is expiring soon on {$exp}. You can easily renew via UPI or at the front desk!");
                @endphp
                <div class="flex items-center justify-between gap-3 py-3 text-sm">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ $r['name'] }}</div>
                        <div class="text-xs text-muted">Expires {{ $exp }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="btn-secondary text-xs py-1.5 px-3 min-h-[36px]">Remind</a>
                </div>
            @empty
                <p class="text-sm text-muted py-4 text-center">No renewals due in the next 7 days.</p>
            @endforelse
        </div>
    </div>

    <div class="card p-5">
        <h2 class="font-bold text-base mb-3">Absentee Alerts (7+ Days Away)</h2>
        <div class="divide-y divide-[var(--line)]">
            @forelse($stats['absenteeMembers'] as $a)
                @php
                    $wa = preg_replace('/[^0-9]/', '', $a['mobile']);
                    $msg = urlencode("Hi {$a['name']}, we missed seeing you at {$owner->gym_name} this week! Hope to see you back soon!");
                @endphp
                <div class="flex items-center justify-between gap-3 py-3 text-sm">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ $a['name'] }}</div>
                        <div class="text-xs text-muted">{{ $a['mobile'] }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="btn-secondary text-xs py-1.5 px-3 min-h-[36px]">Check In</a>
                </div>
            @empty
                <p class="text-sm text-muted py-4 text-center">All active members have checked in recently.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isDark = document.body.classList.contains('dark');
const tickColor = isDark ? '#9ab0c9' : '#52657c';
const gridColor = isDark ? 'rgba(255,255,255,.08)' : 'rgba(15,31,51,.07)';
const accent = getComputedStyle(document.documentElement).getPropertyValue('--o').trim() || '#e8590c';

const revData = @json($stats['revenueData']);
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: revData.map(d => d.month + ' ' + String(d.year).slice(-2)),
        datasets: [{ label: 'Revenue (₹)', data: revData.map(d => d.revenue), backgroundColor: accent, borderRadius: 8 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { color: tickColor }, grid: { display: false } }, y: { ticks: { color: tickColor }, grid: { color: gridColor } } } }
});

const peakData = @json($stats['peakHours']);
new Chart(document.getElementById('peakChart'), {
    type: 'line',
    data: {
        labels: peakData.map(d => d.hour + ':00'),
        datasets: [{ label: 'Check-ins', data: peakData.map(d => d.count), borderColor: '#0b55e0', backgroundColor: 'rgba(47,134,255,0.16)', fill: true, tension: 0.35 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { color: tickColor, maxTicksLimit: 8 }, grid: { display: false } }, y: { ticks: { color: tickColor, stepSize: 1 }, grid: { color: gridColor } } } }
});
</script>
@endpush

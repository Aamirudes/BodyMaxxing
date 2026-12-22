@extends('layouts.app', ['portal' => 'owner'])
@section('title', 'Analytics — BodyMaxxing')
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold">Gym Analytics</h1>
    <p class="text-sm text-muted mt-1">Revenue growth, peak hours, retention, and absentee alerts.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="card p-5">
        <div class="text-xs text-muted">Monthly Revenue</div>
        <div class="text-2xl font-extrabold text-primary mt-1">₹{{ number_format($stats['monthlyRevenue']) }}</div>
        <div class="text-xs mt-1 {{ $stats['momGrowth'] >= 0 ? 'text-green-400' : 'text-red-400' }}">{{ $stats['momGrowth'] >= 0 ? '+' : '' }}{{ $stats['momGrowth'] }}% MoM</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted">Lifetime Revenue</div>
        <div class="text-2xl font-extrabold mt-1">₹{{ number_format($stats['lifetimeRevenue']) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted">ARPU / LTV</div>
        <div class="text-lg font-extrabold mt-1">₹{{ number_format($stats['arpu']) }} / ₹{{ number_format($stats['ltv']) }}</div>
    </div>
    <div class="card p-5">
        <div class="text-xs text-muted">Churn / PT Util.</div>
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
                <div class="flex items-center justify-between py-2 border-b border-highlight last:border-0 text-sm">
                    <div>
                        <div class="font-semibold">{{ $r['name'] }}</div>
                        <div class="text-xs text-muted">Expires {{ $exp }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="text-xs text-primary underline">Remind on WhatsApp</a>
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
                <div class="flex items-center justify-between py-2 border-b border-highlight last:border-0 text-sm">
                    <div>
                        <div class="font-semibold">{{ $a['name'] }}</div>
                        <div class="text-xs text-muted">{{ $a['mobile'] }}</div>
                    </div>
                    <a href="https://wa.me/{{ $wa }}?text={{ $msg }}" target="_blank" class="text-xs text-primary underline">Check in (WhatsApp)</a>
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
const revData = @json($stats['revenueData']);
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: revData.map(d => d.month + ' ' + String(d.year).slice(-2)),
        datasets: [{ label: 'Revenue (₹)', data: revData.map(d => d.revenue), backgroundColor: '#E2F040', borderRadius: 8 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { x: { ticks: { color: '#C8C8D0' }, grid: { display: false } }, y: { ticks: { color: '#C8C8D0' }, grid: { color: '#2A2A35' } } } }
});

const peakData = @json($stats['peakHours']);
new Chart(document.getElementById('peakChart'), {
    type: 'line',
    data: {
        labels: peakData.map(d => d.hour + ':00'),
        datasets: [{ label: 'Check-ins', data: peakData.map(d => d.count), borderColor: '#E2F040', backgroundColor: 'rgba(226,240,64,0.15)', fill: true, tension: 0.35 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { x: { ticks: { color: '#C8C8D0' }, grid: { display: false } }, y: { ticks: { color: '#C8C8D0', stepSize: 1 }, grid: { color: '#2A2A35' } } } }
});
</script>
@endpush

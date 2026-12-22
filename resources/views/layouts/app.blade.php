<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'BodyMaxxing')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icon.svg">
    <meta name="theme-color" content="#e8590c">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'] },
                    colors: {
                        bg: 'var(--bg)',
                        surface: 'var(--card)',
                        highlight: 'var(--soft)',
                        primary: 'var(--o)',
                        'primary-dark': '#c94908',
                        muted: 'var(--mute)',
                        ink: 'var(--ink)',
                        limeb: '#a5e94d',
                    }
                }
            }
        }
    </script>
    <style>
        @property --v{syntax:'<number>';inherits:false;initial-value:0}
        :root{
            --o:#e8590c;
            --ink:#0f1f33;
            --mute:#47596f;
            --soft:#e8f2fc;
            --card:#ffffff;
            --line:#d5e6f7;
            --bg:#e6f4ff;
            color-scheme:light;
        }
        *{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
        body{
            min-height:100vh;
            background:linear-gradient(180deg,#bfe3ff 0,#e6f4ff 38%,#ffffff 100%) fixed;
            color:var(--ink);
            font:15px/1.45 system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
            font-variant-numeric:tabular-nums;
            margin:0;
        }
        body:before{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background:
                radial-gradient(circle at 90% 14%,#7dcbffaa,transparent 38%),
                radial-gradient(circle at 5% 55%,#9ad8ffaa,transparent 40%),
                radial-gradient(circle at 86% 88%,#aee0ff99,transparent 40%);
        }
        body.dark{
            --ink:#eef6ff;--mute:#a9bdd4;--soft:#1b314c;--card:#122339;--line:#24405f;--bg:#0a1626;
            background:#0a1626;color-scheme:dark;
        }
        body.dark:before{opacity:.18}
        .card{
            background:rgba(255,255,255,.58);
            border:1px solid rgba(255,255,255,.92);
            border-radius:20px;
            box-shadow:inset 0 1px #fff,0 8px 24px rgba(59,130,196,.15);
            backdrop-filter:blur(18px) saturate(1.5);
            -webkit-backdrop-filter:blur(18px) saturate(1.5);
        }
        body.dark .card{
            background:rgba(255,255,255,.07);
            border-color:rgba(255,255,255,.14);
            box-shadow:none;
        }
        .glass-nav{
            background:rgba(255,255,255,.65);
            border:1px solid rgba(255,255,255,.95);
            box-shadow:inset 0 1px #fff,0 8px 24px rgba(59,130,196,.14);
            backdrop-filter:blur(18px) saturate(1.5);
            -webkit-backdrop-filter:blur(18px) saturate(1.5);
        }
        body.dark .glass-nav{
            background:rgba(18,35,57,.92);
            border-color:rgba(255,255,255,.14);
            box-shadow:none;
        }
        .bento-orange{
            background:var(--o);color:#fff;border:1px solid rgba(255,255,255,.5);
            border-radius:20px;box-shadow:0 8px 22px rgba(232,89,12,.26);
        }
        .bento-blue{
            background:linear-gradient(160deg,#2f86ff,#0b55e0);color:#fff;
            border:1px solid rgba(255,255,255,.5);border-radius:20px;
            box-shadow:0 8px 22px rgba(11,85,224,.24);
        }
        .bento-lime{
            background:#a5e94d;color:#171a21;
            border:1px solid rgba(255,255,255,.7);border-radius:20px;
            box-shadow:0 8px 22px rgba(120,185,40,.22);
        }
        .input-gb{
            width:100%;min-height:46px;background:var(--card);border:1px solid var(--line);
            color:var(--ink);border-radius:14px;padding:0.65rem 0.9rem;outline:none;transition:border-color .15s,box-shadow .15s;
        }
        .input-gb:focus{border-color:var(--o);box-shadow:0 0 0 3px rgba(232,89,12,.16)}
        .btn-primary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:46px;
            background:var(--o);color:#fff;font-weight:700;border-radius:14px;padding:.65rem 1.2rem;
            border:1px solid rgba(255,255,255,.35);box-shadow:0 6px 16px rgba(232,89,12,.24);
            transition:transform .12s,opacity .15s;cursor:pointer;
        }
        .btn-primary:hover{opacity:.94}.btn-primary:active{transform:scale(.97)}
        .btn-secondary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:46px;
            background:rgba(255,255,255,.78);color:var(--ink);font-weight:600;border-radius:14px;padding:.6rem 1rem;
            border:1px solid var(--line);transition:transform .12s,background .15s;cursor:pointer;
        }
        body.dark .btn-secondary{background:var(--soft);color:var(--ink);border-color:var(--line)}
        .btn-secondary:hover{background:var(--soft)}.btn-secondary:active{transform:scale(.97)}
        .btn-danger{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:42px;
            background:rgba(239,68,68,.12);color:#dc2626;border:1px solid rgba(239,68,68,.35);
            font-weight:600;border-radius:14px;padding:.55rem .9rem;cursor:pointer;
        }
        body.dark .btn-danger{color:#ff7b7b}
        .btn-danger:hover{background:rgba(239,68,68,.2)}
        .badge-lime{background:#a5e94d;color:#171a21;border:1px solid rgba(23,26,33,.08);font-weight:700}
        .badge-green{background:rgba(16,185,129,.15);color:#047857;border:1px solid rgba(16,185,129,.3);font-weight:600}
        body.dark .badge-green{color:#6ee7b7}
        .badge-red{background:rgba(239,68,68,.14);color:#b91c1c;border:1px solid rgba(239,68,68,.3);font-weight:600}
        body.dark .badge-red{color:#fca5a5}
        .badge-amber{background:rgba(245,158,11,.16);color:#b45309;border:1px solid rgba(245,158,11,.35);font-weight:600}
        body.dark .badge-amber{color:#fcd34d}
        .rise>*{animation:rise .35s ease-out backwards}
        @keyframes rise{from{opacity:0;transform:translateY(10px)}}
        .text-white-force{color:#fff!important}
        @media print{.no-print{display:none!important}body{background:#fff!important;color:#000!important}body:before{display:none!important}}
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">
<script>
try {
    if (localStorage.getItem('bm_dark') === '1') document.body.classList.add('dark');
    const acc = localStorage.getItem('bm_accent');
    if (acc) document.documentElement.style.setProperty('--o', acc);
} catch (e) {}
</script>
@php $portal = $portal ?? 'public'; @endphp

@if($portal === 'public')
    <main class="min-h-screen rise">
        @if(session('success'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-emerald-500/40 bg-emerald-500/15 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm font-medium">{{ session('success') }}</div></div>
        @endif
        @if(session('error'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-red-500/40 bg-red-500/15 text-red-700 dark:text-red-200 px-4 py-3 text-sm font-medium">{{ session('error') }}</div></div>
        @endif
        @if($errors->any())
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-red-500/40 bg-red-500/15 text-red-700 dark:text-red-200 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div></div>
        @endif
        @yield('content')
    </main>
@else
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="no-print w-full lg:w-64 glass-nav lg:min-h-screen lg:sticky lg:top-0 lg:h-screen flex-shrink-0 lg:border-r">
            <div class="p-5 flex items-center justify-between lg:block">
                <a href="{{ $portal === 'admin' ? route('admin.dashboard') : ($portal === 'owner' ? route('owner.dashboard') : route('member.dashboard')) }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bento-orange flex items-center justify-center font-extrabold text-base text-white">BM</div>
                    <div>
                        <div class="font-extrabold text-lg leading-tight tracking-tight">BodyMaxxing</div>
                        <div class="text-[11px] text-muted uppercase tracking-wider font-semibold">{{ $portal }} Portal</div>
                    </div>
                </a>
                <div class="flex items-center gap-2 lg:hidden">
                    <button type="button" onclick="toggleBmTheme()" class="btn-secondary py-2 px-3 text-sm min-h-0" aria-label="Toggle theme">◐</button>
                    <button type="button" onclick="document.getElementById('gb-nav').classList.toggle('hidden')" class="btn-secondary py-2 px-3 text-sm min-h-0">Menu</button>
                </div>
            </div>

            <nav id="gb-nav" class="hidden lg:flex flex-col gap-1 px-3 pb-5 text-sm">
                @if($portal === 'admin')
                    @php
                        $links = [
                            ['route' => 'admin.dashboard', 'label' => '🏠  Dashboard'],
                            ['route' => 'admin.pending', 'label' => '⏳  Pending Approvals'],
                            ['route' => 'admin.renewals', 'label' => '🔄  Renewals'],
                            ['route' => 'admin.approved', 'label' => '✅  Active Owners'],
                            ['route' => 'admin.locked', 'label' => '🔒  Locked Owners'],
                            ['route' => 'admin.codes', 'label' => '🎟️  Trial Codes'],
                            ['route' => 'admin.exercises', 'label' => '🏋️  Exercises & GIFs'],
                            ['route' => 'admin.settings', 'label' => '💳  UPI & Settings'],
                        ];
                    @endphp
                @elseif($portal === 'owner')
                    @php
                        $links = [
                            ['route' => 'owner.dashboard', 'label' => '🏠  Dashboard'],
                            ['route' => 'owner.members.index', 'label' => '👥  Members'],
                            ['route' => 'owner.members.create', 'label' => '➕  Add Member'],
                            ['route' => 'owner.analytics', 'label' => '📊  Analytics'],
                            ['route' => 'owner.workouts', 'label' => '🏋️  Essential Workouts'],
                            ['route' => 'owner.qr', 'label' => '📱  Check-in QR'],
                            ['route' => 'owner.products.index', 'label' => '🛒  Products & PT'],
                            ['route' => 'owner.payment-settings', 'label' => '💳  My UPI Settings'],
                            ['route' => 'owner.renew', 'label' => '🔁  Subscription / Renew'],
                        ];
                    @endphp
                @else
                    @php
                        $links = [
                            ['route' => 'member.dashboard', 'label' => '🏠  My Arena App'],
                            ['route' => 'member.checkin', 'label' => '📷  QR Check In'],
                            ['route' => 'member.prs', 'label' => '🏋️  PR Tracker'],
                            ['route' => 'member.leaderboard', 'label' => '🏆  Leaderboard'],
                            ['route' => 'member.products', 'label' => '🛒  Gym Store'],
                        ];
                    @endphp
                @endif

                @foreach($links as $link)
                    @php $active = request()->routeIs($link['route']) || (str_ends_with($link['route'], '.index') && request()->routeIs(str_replace('.index', '.*', $link['route'])) && !request()->routeIs(str_replace('.index', '.create', $link['route']))); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="px-3.5 py-2.5 rounded-2xl font-semibold transition {{ $active ? 'bento-orange text-white' : 'text-muted hover:bg-highlight hover:text-ink' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="mt-4 pt-4 border-t border-[var(--line)] space-y-2">
                    <button type="button" onclick="toggleBmTheme()" class="hidden lg:flex w-full items-center gap-2 px-3.5 py-2.5 rounded-2xl text-muted hover:bg-highlight hover:text-ink font-semibold text-left">
                        <span>◐</span> Toggle Dark Mode
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-2xl text-red-600 dark:text-red-400 hover:bg-red-500/10 font-semibold">↩ Sign Out</button>
                    </form>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto rise">
            @if(session('success'))
                <div class="no-print mb-5 rounded-2xl border border-emerald-500/40 bg-emerald-500/15 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="no-print mb-5 rounded-2xl border border-red-500/40 bg-red-500/15 text-red-700 dark:text-red-200 px-4 py-3 text-sm font-medium">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="no-print mb-5 rounded-2xl border border-red-500/40 bg-red-500/15 text-red-700 dark:text-red-200 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@endif

<script>
function toggleBmTheme() {
    const on = document.body.classList.toggle('dark');
    try { localStorage.setItem('bm_dark', on ? '1' : '0'); } catch (e) {}
}
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        if (btn) {
            const old = btn.innerText;
            btn.innerText = 'Copied!';
            setTimeout(() => btn.innerText = old, 1400);
        }
    });
}
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}
</script>
@stack('scripts')
</body>
</html>

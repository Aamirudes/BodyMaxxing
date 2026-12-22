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
                    fontFamily: { sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'] },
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
            --mute:#52657c;
            --soft:#eef5fc;
            --card:#ffffff;
            --line:rgba(15,31,51,.09);
            --bg:#e6f4ff;
            color-scheme:light;
        }
        *{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
        body{
            min-height:100vh;
            background:linear-gradient(180deg,#cfe9ff 0,#edf6ff 42%,#f8fbff 100%) fixed;
            color:var(--ink);
            font:14.5px/1.5 system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
            font-variant-numeric:tabular-nums;
            margin:0;
        }
        body:before{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background:
                radial-gradient(circle at 92% 10%,#8fd4ff88,transparent 36%),
                radial-gradient(circle at 4% 58%,#b3dfff77,transparent 40%),
                radial-gradient(circle at 84% 92%,#c5e7ff66,transparent 38%);
        }
        body.dark{
            --ink:#eef6ff;--mute:#9ab0c9;--soft:#182b43;--card:#112034;--line:rgba(255,255,255,.10);--bg:#091524;
            background:#091524;color-scheme:dark;
        }
        body.dark:before{opacity:.14}
        .card{
            background:rgba(255,255,255,.72);
            border:1px solid rgba(255,255,255,.95);
            border-radius:18px;
            box-shadow:0 1px 2px rgba(15,31,51,.04),0 8px 24px rgba(32,96,164,.08);
            backdrop-filter:blur(16px) saturate(1.4);
            -webkit-backdrop-filter:blur(16px) saturate(1.4);
        }
        body.dark .card{
            background:rgba(17,32,52,.78);
            border-color:rgba(255,255,255,.09);
            box-shadow:0 4px 20px rgba(0,0,0,.22);
        }
        .glass-nav{
            background:rgba(255,255,255,.78);
            border-color:var(--line);
            box-shadow:0 1px 3px rgba(15,31,51,.04),0 8px 24px rgba(32,96,164,.08);
            backdrop-filter:blur(20px) saturate(1.5);
            -webkit-backdrop-filter:blur(20px) saturate(1.5);
        }
        body.dark .glass-nav{
            background:rgba(13,26,43,.88);
            border-color:rgba(255,255,255,.09);
            box-shadow:0 8px 28px rgba(0,0,0,.35);
        }
        .bento-orange{
            background:linear-gradient(145deg,#f0671a,#df5209);color:#fff;
            border:1px solid rgba(255,255,255,.28);border-radius:18px;
            box-shadow:0 8px 22px rgba(232,89,12,.22);
        }
        .bento-blue{
            background:linear-gradient(145deg,#2f86ff,#0b55e0);color:#fff;
            border:1px solid rgba(255,255,255,.28);border-radius:18px;
            box-shadow:0 8px 22px rgba(11,85,224,.20);
        }
        .bento-lime{
            background:linear-gradient(145deg,#b0f057,#97dd3f);color:#14200c;
            border:1px solid rgba(255,255,255,.55);border-radius:18px;
            box-shadow:0 8px 20px rgba(120,185,40,.18);
        }
        .input-gb{
            width:100%;min-height:44px;background:var(--card);border:1px solid var(--line);
            color:var(--ink);border-radius:12px;padding:0.6rem 0.85rem;font-size:14px;outline:none;
            transition:border-color .15s,box-shadow .15s;
        }
        .input-gb:focus{border-color:var(--o);box-shadow:0 0 0 3px rgba(232,89,12,.14)}
        .btn-primary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:44px;
            background:var(--o);color:#fff;font-weight:600;font-size:14px;border-radius:12px;padding:.6rem 1.1rem;
            border:1px solid rgba(255,255,255,.2);box-shadow:0 4px 14px rgba(232,89,12,.22);
            transition:transform .12s,opacity .15s;cursor:pointer;white-space:nowrap;
        }
        .btn-primary:hover{opacity:.93}.btn-primary:active{transform:scale(.98)}
        .btn-secondary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:44px;
            background:rgba(255,255,255,.85);color:var(--ink);font-weight:600;font-size:14px;border-radius:12px;padding:.55rem .95rem;
            border:1px solid var(--line);transition:transform .12s,background .15s,border-color .15s;cursor:pointer;white-space:nowrap;
        }
        body.dark .btn-secondary{background:rgba(255,255,255,.06);color:var(--ink);border-color:var(--line)}
        .btn-secondary:hover{background:var(--soft);border-color:rgba(15,31,51,.18)}.btn-secondary:active{transform:scale(.98)}
        body.dark .btn-secondary:hover{background:rgba(255,255,255,.11)}
        .btn-danger{
            display:inline-flex;align-items:center;justify-content:center;gap:.4rem;min-height:42px;
            background:rgba(239,68,68,.10);color:#dc2626;border:1px solid rgba(239,68,68,.26);
            font-weight:600;font-size:13px;border-radius:12px;padding:.5rem .9rem;cursor:pointer;transition:background .15s;white-space:nowrap;
        }
        body.dark .btn-danger{color:#fca5a5}
        .btn-danger:hover{background:rgba(239,68,68,.18)}
        .badge-lime{background:#a5e94d;color:#17220d;border:1px solid rgba(23,34,13,.08);font-weight:700}
        .badge-green{background:rgba(16,185,129,.12);color:#047857;border:1px solid rgba(16,185,129,.25);font-weight:600}
        body.dark .badge-green{color:#6ee7b7}
        .badge-red{background:rgba(239,68,68,.11);color:#b91c1c;border:1px solid rgba(239,68,68,.25);font-weight:600}
        body.dark .badge-red{color:#fca5a5}
        .badge-amber{background:rgba(245,158,11,.13);color:#b45309;border:1px solid rgba(245,158,11,.28);font-weight:600}
        body.dark .badge-amber{color:#fcd34d}
        .no-scrollbar::-webkit-scrollbar{display:none}.no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
        .rise>*{animation:rise .28s ease-out backwards}
        @keyframes rise{from{opacity:0;transform:translateY(8px)}}

        /* =========================================================
           THEME 2: CYBER OBSIDIAN (Animated Neon HUD)
           ========================================================= */
        @keyframes bmAurora{
            0%{transform:translate3d(0,0,0) scale(1)}
            50%{transform:translate3d(-3%,2%,0) scale(1.08)}
            100%{transform:translate3d(2%,-3%,0) scale(1.03)}
        }
        @keyframes bmGridDrift{
            0%{background-position:0 0,0 0}
            100%{background-position:44px 44px,44px 44px}
        }
        body[data-theme="cyber"]{
            --o:#ff2e93;
            --ink:#eef8ff;
            --mute:#8ba6c7;
            --soft:#121b30;
            --card:#0c1324;
            --line:rgba(0,245,212,.22);
            --bg:#06070d;
            background:#06070d;
            color:#eef8ff;
            color-scheme:dark;
        }
        body[data-theme="cyber"]:before{
            opacity:1;
            background:
                radial-gradient(circle at 15% 18%,rgba(0,245,212,.22),transparent 36%),
                radial-gradient(circle at 86% 12%,rgba(255,46,147,.26),transparent 34%),
                radial-gradient(circle at 75% 88%,rgba(124,58,237,.24),transparent 38%);
            animation:bmAurora 14s ease-in-out infinite alternate;
        }
        body[data-theme="cyber"]:after{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background-image:
                linear-gradient(rgba(0,245,212,.045) 1px,transparent 1px),
                linear-gradient(90deg,rgba(0,245,212,.045) 1px,transparent 1px);
            background-size:44px 44px;
            animation:bmGridDrift 22s linear infinite;
            mask-image:radial-gradient(ellipse at center,rgba(0,0,0,.9),rgba(0,0,0,.25));
            -webkit-mask-image:radial-gradient(ellipse at center,rgba(0,0,0,.9),rgba(0,0,0,.25));
        }
        body[data-theme="cyber"] .card{
            background:rgba(11,16,32,.78);
            border:1px solid rgba(0,245,212,.24);
            border-radius:12px;
            box-shadow:inset 0 1px 0 rgba(0,245,212,.18),0 10px 30px rgba(0,0,0,.45),0 0 22px rgba(0,245,212,.05);
        }
        body[data-theme="cyber"] .glass-nav{
            background:rgba(7,10,20,.88);
            border-color:rgba(0,245,212,.24);
            box-shadow:0 0 28px rgba(0,245,212,.09),0 10px 30px rgba(0,0,0,.55);
        }
        body[data-theme="cyber"] .bento-orange{
            background:linear-gradient(135deg,#ff2e93,#9333ea);
            border:1px solid rgba(255,120,190,.45);
            border-radius:12px;
            box-shadow:0 0 26px rgba(255,46,147,.32),inset 0 1px 0 rgba(255,255,255,.32);
        }
        body[data-theme="cyber"] .bento-blue{
            background:linear-gradient(135deg,#00d4ff,#0052ff);
            border:1px solid rgba(0,245,212,.45);
            border-radius:12px;
            box-shadow:0 0 24px rgba(0,212,255,.26),inset 0 1px 0 rgba(255,255,255,.3);
        }
        body[data-theme="cyber"] .bento-lime{
            background:linear-gradient(135deg,#39ff14,#00f5a0);
            color:#06130b;
            border:1px solid rgba(255,255,255,.5);
            border-radius:12px;
            box-shadow:0 0 24px rgba(0,245,160,.26);
        }
        body[data-theme="cyber"] .btn-primary{
            background:linear-gradient(135deg,#ff2e93,#a855f7);
            border:1px solid rgba(255,255,255,.28);
            border-radius:10px;
            box-shadow:0 0 20px rgba(255,46,147,.34);
            color:#fff;
        }
        body[data-theme="cyber"] .btn-secondary{
            background:rgba(16,24,46,.82);
            border:1px solid rgba(0,245,212,.30);
            border-radius:10px;
            color:#e6f9ff;
        }
        body[data-theme="cyber"] .btn-secondary:hover{
            background:rgba(0,245,212,.12);
            border-color:#00f5d4;
            box-shadow:0 0 14px rgba(0,245,212,.22);
        }
        body[data-theme="cyber"] .input-gb{
            background:#090f1e;
            border:1px solid rgba(0,245,212,.25);
            border-radius:10px;
            color:#eef8ff;
        }
        body[data-theme="cyber"] .input-gb:focus{
            border-color:#00f5d4;
            box-shadow:0 0 0 3px rgba(0,245,212,.18);
        }
        body[data-theme="cyber"] .badge-lime{
            background:rgba(0,245,212,.16);
            color:#5fffe8;
            border:1px solid rgba(0,245,212,.45);
        }

        /* =========================================================
           THEME 3: SOLAR BRUTAL (Warm Editorial Neo-Brutalist)
           ========================================================= */
        @keyframes bmSunFloat{
            0%{transform:translate3d(0,0,0) scale(1)}
            100%{transform:translate3d(2%,-2%,0) scale(1.06)}
        }
        body[data-theme="solar"]{
            --o:#ff5a1f;
            --ink:#161310;
            --mute:#5b5145;
            --soft:#ede2cf;
            --card:#fffaf0;
            --line:#161310;
            --bg:#f6eee0;
            background:#f6eee0;
            color:#161310;
            color-scheme:light;
        }
        body[data-theme="solar"]:before{
            opacity:.9;
            background:
                radial-gradient(circle at 90% 10%,rgba(255,174,66,.38),transparent 34%),
                radial-gradient(circle at 8% 72%,rgba(255,90,31,.20),transparent 36%),
                radial-gradient(circle at 82% 86%,rgba(199,244,100,.34),transparent 32%);
            animation:bmSunFloat 12s ease-in-out infinite alternate;
        }
        body[data-theme="solar"]:after{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background-image:radial-gradient(rgba(22,19,16,.11) 1px,transparent 1px);
            background-size:18px 18px;
        }
        body[data-theme="solar"].dark{
            --ink:#fbf3e4;--mute:#c7b8a0;--soft:#2a241d;--card:#1f1a15;--line:#f4a261;--bg:#14110e;
            background:#14110e;color:#fbf3e4;color-scheme:dark;
        }
        body[data-theme="solar"].dark:after{
            background-image:radial-gradient(rgba(251,243,228,.08) 1px,transparent 1px);
        }
        body[data-theme="solar"] .card{
            background:var(--card);
            border:2.5px solid var(--line);
            border-radius:16px;
            box-shadow:5px 5px 0 var(--line);
            backdrop-filter:none;-webkit-backdrop-filter:none;
        }
        body[data-theme="solar"] .glass-nav{
            background:var(--card);
            border-color:var(--line);
            border-width:2px;
            box-shadow:0 4px 0 var(--line);
            backdrop-filter:none;-webkit-backdrop-filter:none;
        }
        body[data-theme="solar"] .bento-orange{
            background:#ff5a1f;color:#fff;
            border:2.5px solid #161310;border-radius:16px;
            box-shadow:5px 5px 0 #161310;
        }
        body[data-theme="solar"] .bento-blue{
            background:#1b4dff;color:#fff;
            border:2.5px solid #161310;border-radius:16px;
            box-shadow:5px 5px 0 #161310;
        }
        body[data-theme="solar"] .bento-lime{
            background:#c7f464;color:#161310;
            border:2.5px solid #161310;border-radius:16px;
            box-shadow:5px 5px 0 #161310;
        }
        body[data-theme="solar"] .btn-primary{
            background:#ff5a1f;color:#fff;
            border:2.5px solid #161310;border-radius:12px;
            box-shadow:3px 3px 0 #161310;
            font-weight:800;
        }
        body[data-theme="solar"] .btn-primary:active{transform:translate(2px,2px);box-shadow:1px 1px 0 #161310}
        body[data-theme="solar"] .btn-secondary{
            background:var(--card);color:var(--ink);
            border:2px solid var(--line);border-radius:12px;
            box-shadow:3px 3px 0 var(--line);
            font-weight:700;
        }
        body[data-theme="solar"] .btn-secondary:active{transform:translate(2px,2px);box-shadow:1px 1px 0 var(--line)}
        body[data-theme="solar"] .input-gb{
            background:var(--card);
            border:2px solid var(--line);
            border-radius:12px;
            box-shadow:2px 2px 0 rgba(22,19,16,.14);
        }
        body[data-theme="solar"] .badge-lime{
            background:#c7f464;color:#161310;
            border:1.5px solid #161310;
            box-shadow:2px 2px 0 #161310;
            font-weight:800;
        }
        body[data-theme="solar"] h1{font-weight:900;letter-spacing:-.035em}

        /* Theme Studio modal */
        dialog#bm-theme-modal{
            padding:0;border:1px solid var(--line);border-radius:24px;
            background:var(--card);color:var(--ink);
            width:calc(100% - 2rem);max-width:520px;margin:auto;
            box-shadow:0 24px 64px rgba(0,0,0,.32);overflow:hidden;
        }
        dialog#bm-theme-modal::backdrop{background:rgba(6,10,20,.62);backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
        .ts-card{
            display:flex;align-items:center;gap:14px;width:100%;text-align:left;
            padding:12px;border-radius:16px;border:2px solid var(--line);background:var(--soft);
            cursor:pointer;transition:transform .14s,border-color .14s;
        }
        .ts-card:hover{transform:translateY(-1px)}
        .ts-card.active{border-color:var(--o);box-shadow:0 0 0 3px rgba(232,89,12,.16)}
        @media(prefers-reduced-motion:reduce){body:before,body:after{animation:none!important}}
        @media print{.no-print{display:none!important}body{background:#fff!important;color:#000!important}body:before,body:after{display:none!important}}
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">
<script>
try {
    if (localStorage.getItem('bm_dark') === '1') document.body.classList.add('dark');
    const th = localStorage.getItem('bm_theme') || 'sky';
    document.body.dataset.theme = th;
    const acc = localStorage.getItem('bm_accent');
    if (acc && th === 'sky') document.documentElement.style.setProperty('--o', acc);
} catch (e) {}
</script>
@php $portal = $portal ?? 'public'; @endphp

@if($portal === 'public')
    <main class="min-h-screen rise">
        @if(session('success'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-emerald-500/35 bg-emerald-500/12 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm font-medium">{{ session('success') }}</div></div>
        @endif
        @if(session('error'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-red-500/35 bg-red-500/12 text-red-700 dark:text-red-200 px-4 py-3 text-sm font-medium">{{ session('error') }}</div></div>
        @endif
        @if($errors->any())
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-2xl border border-red-500/35 bg-red-500/12 text-red-700 dark:text-red-200 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div></div>
        @endif
        @yield('content')
    </main>
@else
    @php
        $navGroups = match ($portal) {
            'admin' => [
                ['label' => 'Platform', 'items' => [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6'],
                    ['route' => 'admin.pending', 'label' => 'Pending', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'admin.renewals', 'label' => 'Renewals', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ]],
                ['label' => 'Gyms', 'items' => [
                    ['route' => 'admin.approved', 'label' => 'Active Owners', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['route' => 'admin.locked', 'label' => 'Locked Owners', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ['route' => 'admin.codes', 'label' => 'Trial Codes', 'icon' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
                ]],
                ['label' => 'System', 'items' => [
                    ['route' => 'admin.exercises', 'label' => 'Exercises & GIFs', 'icon' => 'M4 8h2v8H4V8zm14 0h2v8h-2V8zM2 10h2v4H2v-4zm18 0h2v4h-2v-4zM6 11h12v2H6v-2z'],
                    ['route' => 'admin.settings', 'label' => 'UPI & Settings', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                ]],
            ],
            'owner' => [
                ['label' => 'Overview', 'items' => [
                    ['route' => 'owner.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6'],
                    ['route' => 'owner.members.index', 'label' => 'Members', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['route' => 'owner.analytics', 'label' => 'Analytics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ]],
                ['label' => 'Gym Operations', 'items' => [
                    ['route' => 'owner.workouts', 'label' => 'Workouts', 'icon' => 'M4 8h2v8H4V8zm14 0h2v8h-2V8zM2 10h2v4H2v-4zm18 0h2v4h-2v-4zM6 11h12v2H6v-2z'],
                    ['route' => 'owner.qr', 'label' => 'Check-in QR', 'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z'],
                    ['route' => 'owner.products.index', 'label' => 'Store & PT', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ]],
                ['label' => 'Account', 'items' => [
                    ['route' => 'owner.payment-settings', 'label' => 'UPI Settings', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                    ['route' => 'owner.renew', 'label' => 'Subscription', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ]],
            ],
            default => [
                ['label' => 'Arena', 'items' => [
                    ['route' => 'member.dashboard', 'label' => 'My Arena App', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6'],
                    ['route' => 'member.checkin', 'label' => 'QR Check In', 'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4'],
                    ['route' => 'member.prs', 'label' => 'PR Tracker', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['route' => 'member.leaderboard', 'label' => 'Leaderboard', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m4 0h2a2 2 0 002-2V9a2 2 0 00-2-2h-2'],
                    ['route' => 'member.products', 'label' => 'Gym Store', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ]],
            ],
        };

        $ownerBottomNav = [
            ['route' => 'owner.dashboard', 'label' => 'Home', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6'],
            ['route' => 'owner.members.index', 'label' => 'Members', 'match' => 'owner.members.*', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['route' => 'owner.workouts', 'label' => 'Workouts', 'icon' => 'M4 8h2v8H4V8zm14 0h2v8h-2V8zM2 10h2v4H2v-4zm18 0h2v4h-2v-4zM6 11h12v2H6v-2z'],
            ['route' => 'owner.analytics', 'label' => 'Stats', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['route' => 'owner.products.index', 'label' => 'Store', 'match' => 'owner.products.*', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar (Desktop) / Sticky Top Header (Mobile) -->
        <aside class="no-print w-full lg:w-64 glass-nav sticky top-0 z-30 border-b lg:border-b-0 lg:border-r lg:h-screen flex-shrink-0 flex flex-col">
            <div class="px-4 py-3 lg:px-5 lg:py-5 flex items-center justify-between">
                <a href="{{ $portal === 'admin' ? route('admin.dashboard') : ($portal === 'owner' ? route('owner.dashboard') : route('member.dashboard')) }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 lg:w-10 lg:h-10 rounded-xl bento-orange flex items-center justify-center font-extrabold text-sm text-white flex-shrink-0">BM</div>
                    <div class="min-w-0">
                        <div class="font-extrabold text-[16px] leading-tight tracking-tight truncate">BodyMaxxing</div>
                        <div class="text-[10.5px] text-muted uppercase tracking-widest font-semibold truncate">
                            {{ $portal === 'owner' && isset($currentUser) ? $currentUser->gym_name : $portal.' Portal' }}
                        </div>
                    </div>
                </a>
                <div class="flex items-center gap-1.5 lg:hidden">
                    <button type="button" onclick="openBmThemeStudio()" class="w-9 h-9 rounded-xl border border-[var(--line)] bg-[var(--card)]/70 flex items-center justify-center text-ink" aria-label="Change theme">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    </button>
                    <button type="button" onclick="toggleBmTheme()" class="w-9 h-9 rounded-xl border border-[var(--line)] bg-[var(--card)]/70 flex items-center justify-center text-ink" aria-label="Toggle dark mode">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>
                    <button type="button" onclick="document.getElementById('gb-nav').classList.toggle('hidden')" class="w-9 h-9 rounded-xl border border-[var(--line)] bg-[var(--card)]/70 flex items-center justify-center text-ink" aria-label="Toggle menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            <nav id="gb-nav" class="hidden lg:flex flex-col flex-1 justify-between px-3 pb-4 lg:overflow-y-auto border-t lg:border-t-0 border-[var(--line)] pt-3 lg:pt-0">
                <div class="space-y-5">
                    @foreach($navGroups as $group)
                        <div>
                            <div class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-muted/80">{{ $group['label'] }}</div>
                            <div class="space-y-0.5">
                                @foreach($group['items'] as $link)
                                    @php
                                        $active = request()->routeIs($link['route'])
                                            || (str_ends_with($link['route'], '.index') && request()->routeIs(str_replace('.index', '.*', $link['route'])));
                                    @endphp
                                    <a href="{{ route($link['route']) }}"
                                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] font-medium transition {{ $active ? 'bento-orange text-white font-semibold' : 'text-muted hover:bg-[var(--soft)] hover:text-ink' }}">
                                        <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $active ? 'text-white' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="{{ $link['icon'] }}"/>
                                        </svg>
                                        <span class="truncate">{{ $link['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-3 border-t border-[var(--line)] space-y-1">
                    <button type="button" onclick="openBmThemeStudio()" class="hidden lg:flex w-full items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-[13.5px] text-muted hover:bg-[var(--soft)] hover:text-ink font-medium text-left transition">
                        <span class="flex items-center gap-3">
                            <svg class="w-[18px] h-[18px] opacity-80" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            <span>Themes</span>
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#2f86ff]"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#ff2e93]"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-[#ff5a1f]"></span>
                        </span>
                    </button>
                    <button type="button" onclick="toggleBmTheme()" class="hidden lg:flex w-full items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] text-muted hover:bg-[var(--soft)] hover:text-ink font-medium text-left transition">
                        <svg class="w-[18px] h-[18px] opacity-80" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <span>Dark Mode</span>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13.5px] text-red-600 dark:text-red-400 hover:bg-red-500/10 font-medium text-left transition">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-5 sm:px-6 lg:px-9 lg:py-8 {{ $portal === 'owner' ? 'pb-28 lg:pb-10' : 'pb-10' }} rise">
            @if(session('success'))
                <div class="no-print mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-500/30 bg-emerald-500/12 text-emerald-800 dark:text-emerald-200 px-4 py-3 text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="no-print mb-5 flex items-center gap-2.5 rounded-2xl border border-red-500/30 bg-red-500/12 text-red-700 dark:text-red-200 px-4 py-3 text-sm font-medium">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="no-print mb-5 rounded-2xl border border-red-500/30 bg-red-500/12 text-red-700 dark:text-red-200 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>

        @if($portal === 'owner')
            <!-- Mobile Floating Pill Bottom Navigation -->
            <nav class="no-print lg:hidden fixed bottom-3 left-3 right-3 z-40 glass-nav border rounded-2xl p-1.5 flex items-center gap-1 max-w-md mx-auto">
                @foreach($ownerBottomNav as $item)
                    @php $active = request()->routeIs($item['match'] ?? $item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex-1 flex flex-col items-center justify-center py-2 px-1 rounded-xl text-[10.5px] font-semibold transition {{ $active ? 'bento-orange text-white' : 'text-muted hover:text-ink' }}">
                        <svg class="w-[19px] h-[19px] mb-0.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="{{ $item['icon'] }}"/>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        @endif
    </div>
@endif

<!-- Live Theme Studio Modal -->
<dialog id="bm-theme-modal">
    <div class="flex items-center justify-between px-5 py-4 border-b border-[var(--line)]">
        <div>
            <h2 class="font-extrabold text-base leading-tight">Theme Studio</h2>
            <p class="text-xs text-muted">Transform the entire BodyMaxxing experience instantly.</p>
        </div>
        <button type="button" onclick="document.getElementById('bm-theme-modal').close()" class="w-8 h-8 rounded-full bg-[var(--soft)] border border-[var(--line)] text-lg leading-none flex items-center justify-center">×</button>
    </div>
    <div id="bm-theme-list" class="p-4 space-y-2.5"></div>
</dialog>

<script>
const BM_THEMES = [
    {
        id: 'sky',
        name: 'Sky Glass',
        tag: 'Default',
        desc: 'Airy frosted-glass bento cards, cobalt blue & fiery orange.',
        preview: 'background:linear-gradient(135deg,#bfe3ff,#edf6ff);border:1.5px solid #fff;',
        dots: ['#e8590c', '#2f86ff', '#a5e94d'],
    },
    {
        id: 'cyber',
        name: 'Cyber Obsidian',
        tag: 'Animated HUD',
        desc: 'Living neon aurora, moving cyber grid, laser magenta & volt mint.',
        preview: 'background:radial-gradient(circle at 20% 20%,rgba(0,245,212,.5),transparent 55%),radial-gradient(circle at 85% 80%,rgba(255,46,147,.6),#06070d 65%);border:1.5px solid #00f5d4;',
        dots: ['#ff2e93', '#00f5d4', '#39ff14'],
    },
    {
        id: 'solar',
        name: 'Solar Brutal',
        tag: 'Editorial Pop',
        desc: 'Warm paper grain, bold ink outlines, tactile offset shadows & pop colors.',
        preview: 'background:#f6eee0;border:2.5px solid #161310;box-shadow:3px 3px 0 #161310;',
        dots: ['#ff5a1f', '#1b4dff', '#c7f464'],
    },
];
function setBmThemeStyle(id) {
    const valid = BM_THEMES.some(t => t.id === id) ? id : 'sky';
    document.body.dataset.theme = valid;
    try { localStorage.setItem('bm_theme', valid); } catch (e) {}
    if (valid !== 'sky') {
        document.documentElement.style.removeProperty('--o');
    } else {
        try {
            const acc = localStorage.getItem('bm_accent');
            if (acc) document.documentElement.style.setProperty('--o', acc);
        } catch (e) {}
    }
    renderBmThemeList();
}
function renderBmThemeList() {
    const el = document.getElementById('bm-theme-list');
    if (!el) return;
    const cur = document.body.dataset.theme || 'sky';
    el.innerHTML = BM_THEMES.map(t => `
        <button type="button" onclick="setBmThemeStyle('${t.id}')" class="ts-card ${cur === t.id ? 'active' : ''}">
            <div style="width:64px;height:52px;border-radius:12px;flex-shrink:0;position:relative;overflow:hidden;${t.preview}">
                <div style="position:absolute;bottom:6px;left:6px;display:flex;gap:4px">
                    ${t.dots.map(c => `<span style="width:11px;height:11px;border-radius:99px;background:${c};border:1px solid rgba(0,0,0,.2)"></span>`).join('')}
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="font-extrabold text-sm">${t.name}</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[var(--card)] border border-[var(--line)]">${t.tag}</span>
                </div>
                <div class="text-xs text-muted mt-0.5">${t.desc}</div>
            </div>
            <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 ${cur === t.id ? 'bg-[var(--o)] text-white' : 'border border-[var(--line)]'} text-xs font-bold">${cur === t.id ? '✓' : ''}</div>
        </button>`).join('');
}
function openBmThemeStudio() {
    renderBmThemeList();
    document.getElementById('bm-theme-modal')?.showModal();
}
document.getElementById('bm-theme-modal')?.addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });
function toggleBmTheme() {
    const on = document.body.classList.toggle('dark');
    try { localStorage.setItem('bm_dark', on ? '1' : '0'); } catch (e) {}
}
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        if (btn) {
            const old = btn.innerText;
            btn.innerText = 'Copied';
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

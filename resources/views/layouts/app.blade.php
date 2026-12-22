<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BodyMaxxing')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        bg: '#0D0D12',
                        surface: '#1A1A24',
                        highlight: '#2A2A35',
                        primary: '#E2F040',
                        'primary-dark': '#B5C22D',
                        muted: '#C8C8D0',
                    }
                }
            }
        }
    </script>
    <style>
        body { background: #0D0D12; color: #ffffff; font-family: 'Inter', sans-serif; }
        .card { background: #1A1A24; border: 1px solid #2A2A35; border-radius: 1rem; }
        .input-gb { width: 100%; background: #0D0D12; border: 1px solid #2A2A35; color: #fff; border-radius: 0.75rem; padding: 0.7rem 0.9rem; outline: none; transition: border-color .15s; }
        .input-gb:focus { border-color: #E2F040; }
        .btn-primary { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; background: #E2F040; color: #0D0D12; font-weight: 700; border-radius: 0.75rem; padding: 0.7rem 1.15rem; transition: opacity .15s, transform .1s; }
        .btn-primary:hover { opacity: .92; }
        .btn-secondary { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; background: #2A2A35; color: #fff; font-weight: 600; border-radius: 0.75rem; padding: 0.65rem 1rem; transition: background .15s; }
        .btn-secondary:hover { background: #373746; }
        .btn-danger { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; background: rgba(255,82,82,.14); color: #FF5252; border: 1px solid rgba(255,82,82,.35); font-weight: 600; border-radius: 0.75rem; padding: 0.55rem .9rem; }
        .btn-danger:hover { background: rgba(255,82,82,.25); }
        .badge-lime { background: rgba(226,240,64,.14); color: #E2F040; border: 1px solid rgba(226,240,64,.3); }
        .badge-green { background: rgba(76,175,80,.15); color: #4CAF50; border: 1px solid rgba(76,175,80,.35); }
        .badge-red { background: rgba(255,82,82,.15); color: #FF5252; border: 1px solid rgba(255,82,82,.35); }
        .badge-amber { background: rgba(255,193,7,.15); color: #FFC107; border: 1px solid rgba(255,193,7,.35); }
        @media print { .no-print { display: none !important; } body { background: #fff !important; color: #000 !important; } }
    </style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">
@php
    $portal = $portal ?? 'public';
@endphp

@if($portal === 'public')
    <main class="min-h-screen">
        @if(session('success'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-xl border border-green-500/40 bg-green-500/10 text-green-300 px-4 py-3 text-sm">{{ session('success') }}</div></div>
        @endif
        @if(session('error'))
            <div class="max-w-lg mx-auto px-4 pt-5"><div class="rounded-xl border border-red-500/40 bg-red-500/10 text-red-300 px-4 py-3 text-sm">{{ session('error') }}</div></div>
        @endif
        @yield('content')
    </main>
@else
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <aside class="no-print w-full lg:w-64 bg-surface border-b lg:border-b-0 lg:border-r border-highlight flex-shrink-0">
            <div class="p-5 flex items-center justify-between lg:block">
                <a href="{{ $portal === 'admin' ? route('admin.dashboard') : ($portal === 'owner' ? route('owner.dashboard') : route('member.dashboard')) }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary text-bg flex items-center justify-center font-extrabold text-lg">BM</div>
                    <div>
                        <div class="font-extrabold text-lg leading-tight">BodyMaxxing</div>
                        <div class="text-xs text-muted uppercase tracking-wider">{{ $portal }} Portal</div>
                    </div>
                </a>
                <button type="button" onclick="document.getElementById('gb-nav').classList.toggle('hidden')" class="lg:hidden btn-secondary py-2 px-3 text-sm">Menu</button>
            </div>

            <nav id="gb-nav" class="hidden lg:flex flex-col gap-1 px-3 pb-4 text-sm">
                @if($portal === 'admin')
                    @php
                        $links = [
                            ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
                            ['route' => 'admin.pending', 'label' => 'Pending Approvals'],
                            ['route' => 'admin.renewals', 'label' => 'Renewals'],
                            ['route' => 'admin.approved', 'label' => 'Active Owners'],
                            ['route' => 'admin.locked', 'label' => 'Locked Owners'],
                            ['route' => 'admin.codes', 'label' => 'Trial Codes'],
                            ['route' => 'admin.settings', 'label' => 'UPI & Settings'],
                        ];
                    @endphp
                @elseif($portal === 'owner')
                    @php
                        $links = [
                            ['route' => 'owner.dashboard', 'label' => 'Dashboard'],
                            ['route' => 'owner.members.index', 'label' => 'Members'],
                            ['route' => 'owner.members.create', 'label' => 'Add Member'],
                            ['route' => 'owner.analytics', 'label' => 'Analytics'],
                            ['route' => 'owner.qr', 'label' => 'Check-in QR'],
                            ['route' => 'owner.products.index', 'label' => 'Products & PT'],
                            ['route' => 'owner.payment-settings', 'label' => 'My UPI Settings'],
                            ['route' => 'owner.renew', 'label' => 'Subscription / Renew'],
                        ];
                    @endphp
                @else
                    @php
                        $links = [
                            ['route' => 'member.dashboard', 'label' => 'My Arena'],
                            ['route' => 'member.checkin', 'label' => 'Check In'],
                            ['route' => 'member.prs', 'label' => 'PR Tracker'],
                            ['route' => 'member.leaderboard', 'label' => 'Leaderboard'],
                            ['route' => 'member.products', 'label' => 'Gym Store'],
                        ];
                    @endphp
                @endif

                @foreach($links as $link)
                    @php $active = request()->routeIs($link['route']) || (str_ends_with($link['route'], '.index') && request()->routeIs(str_replace('.index', '.*', $link['route'])) && !request()->routeIs(str_replace('.index', '.create', $link['route']))); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="px-3.5 py-2.5 rounded-xl font-medium transition {{ $active ? 'bg-primary text-bg font-bold' : 'text-muted hover:bg-highlight hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-4 border-t border-highlight">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-xl text-red-400 hover:bg-red-500/10 font-medium">Sign Out</button>
                </form>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="no-print mb-5 rounded-xl border border-green-500/40 bg-green-500/10 text-green-300 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="no-print mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-300 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="no-print mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-300 px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@endif

<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        if (btn) {
            const old = btn.innerText;
            btn.innerText = 'Copied!';
            setTimeout(() => btn.innerText = old, 1400);
        }
    });
}
</script>
@stack('scripts')
</body>
</html>

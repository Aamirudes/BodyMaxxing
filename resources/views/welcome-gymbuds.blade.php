@extends('layouts.app', ['portal' => 'public'])
@section('title', 'BodyMaxxing — Fitness Tracker & Gym Platform')
@push('head')
<link href="https://fonts.googleapis.com/css2?family=Anybody:wght@700;900&family=Figtree:wght@500;600;800&display=swap" rel="stylesheet">
<style>
    :root { --bm-sky: #38bdf8; }
    .bm-hero {
        position: relative;
        min-height: 100svh;
        overflow: hidden;
        background: radial-gradient(circle at 50% 42%, rgba(255,255,255,.52), transparent 56%), var(--bm-sky);
        color: #fff;
        font-family: 'Figtree', system-ui, sans-serif;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: calc(16px + env(safe-area-inset-top)) 20px calc(24px + env(safe-area-inset-bottom));
        transition: background .35s ease;
    }
    body.dark .bm-hero {
        background: radial-gradient(circle at 50% 40%, rgba(255,255,255,.07), transparent 56%), #000000;
    }
    /* Animated perspective floor grid inspired by landing page */
    .bm-hero::after {
        content: "";
        position: absolute;
        z-index: 0;
        left: -60%;
        right: -60%;
        bottom: 0;
        height: 40%;
        background:
            linear-gradient(rgba(255,255,255,.38) 2px, transparent 2px) 0 0 / 100% 44px,
            linear-gradient(90deg, rgba(255,255,255,.38) 2px, transparent 2px) 50% 0 / 64px 100%;
        transform: perspective(360px) rotateX(60deg);
        transform-origin: bottom;
        -webkit-mask: linear-gradient(transparent, #000 70%);
        mask: linear-gradient(transparent, #000 70%);
        animation: bmFloor 2.4s linear infinite;
        pointer-events: none;
    }
    body.dark .bm-hero::after {
        opacity: .22;
    }
    @keyframes bmFloor { to { background-position: 0 44px, 50% 0; } }

    /* Drifting sky bubbles */
    .bm-bg-bub {
        position: absolute;
        bottom: -40px;
        border-radius: 50%;
        border: 1.5px solid rgba(255,255,255,.55);
        z-index: 0;
        pointer-events: none;
        animation: bmRise linear infinite;
    }
    @keyframes bmRise { to { transform: translateY(-112svh) rotate(360deg); opacity: .1; } }

    /* Slide On/Off Light/Dark Switch */
    .bm-switch {
        position: relative;
        width: 58px;
        height: 32px;
        border-radius: 999px;
        border: 1.5px solid rgba(255,255,255,.65);
        background: rgba(255,255,255,.26);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        cursor: pointer;
        padding: 3px;
        display: inline-flex;
        align-items: center;
        transition: background .25s, border-color .25s;
        box-shadow: inset 0 1px 3px rgba(0,0,0,.15);
    }
    .bm-switch-knob {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #fff;
        color: #0756b3;
        display: grid;
        place-items: center;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(0,0,0,.22);
        transform: translateX(0);
        transition: transform .28s cubic-bezier(.34,1.4,.64,1), background .25s, color .25s;
    }
    body.dark .bm-switch {
        background: rgba(255,255,255,.14);
        border-color: rgba(255,255,255,.35);
    }
    body.dark .bm-switch-knob {
        transform: translateX(26px);
        background: #18181b;
        color: #facc15;
    }

    /* Color swatches */
    .bm-sw button {
        width: 28px;
        height: 28px;
        border-radius: 999px;
        border: 2.5px solid #fff;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,.22);
        transition: transform .2s;
    }
    .bm-sw button[aria-pressed="true"] {
        transform: scale(1.22);
        outline: 2px solid #07131f;
    }
    body.dark .bm-sw button[aria-pressed="true"] { outline-color: #fff; }

    /* Athlete halo & sweat */
    .bm-halo {
        fill: none;
        stroke: #fff;
        stroke-width: 3.5;
        transform-origin: 550px 960px;
        animation: bmHalo 3s ease-out infinite;
    }
    @keyframes bmHalo {
        from { transform: scale(.55); opacity: .8; }
        to { transform: scale(1.52); opacity: 0; }
    }
    .bm-sweat circle { animation: bmDrip 1.4s ease-in infinite; }
    .bm-sweat circle + circle { animation-delay: -.7s; }
    @keyframes bmDrip { from { opacity: 1; } to { transform: translateY(80px); opacity: 0; } }

    /* Floating Liquid Glass Bubbles around the muscular body */
    .bm-glass-bubble {
        position: absolute;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        background: linear-gradient(145deg, rgba(255,255,255,.42), rgba(255,255,255,.14));
        border-top: 1.5px solid rgba(255,255,255,.92);
        border-left: 1.5px solid rgba(255,255,255,.72);
        border-right: 1px solid rgba(255,255,255,.32);
        border-bottom: 1px solid rgba(255,255,255,.22);
        backdrop-filter: blur(22px) saturate(1.8);
        -webkit-backdrop-filter: blur(22px) saturate(1.8);
        box-shadow: inset 0 2px 3px rgba(255,255,255,.65), 0 12px 28px rgba(4,40,86,.22);
        color: #fff;
        text-shadow: 0 1px 6px rgba(4,32,68,.35);
        pointer-events: none;
        animation: bmFloat 4.2s ease-in-out infinite;
        white-space: nowrap;
    }
    body.dark .bm-glass-bubble {
        background: linear-gradient(145deg, rgba(255,255,255,.16), rgba(255,255,255,.05));
        border-top-color: rgba(255,255,255,.48);
        border-left-color: rgba(255,255,255,.30);
        border-right-color: rgba(255,255,255,.14);
        border-bottom-color: rgba(255,255,255,.08);
        box-shadow: inset 0 1px 2px rgba(255,255,255,.25), 0 12px 28px rgba(0,0,0,.6);
    }
    @keyframes bmFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .bm-b-cal { top: 14%; left: 2%; animation-delay: 0s; }
    .bm-b-hyd { top: 44%; right: 2%; animation-delay: -1.4s; }
    .bm-b-wrk { bottom: 16%; left: 4%; animation-delay: -2.6s; }
    @media (min-width: 640px) {
        .bm-b-cal { top: 16%; left: 8%; }
        .bm-b-hyd { top: 40%; right: 6%; }
        .bm-b-wrk { bottom: 16%; left: 10%; }
    }
    .bm-cta-main {
        background: #c6f432;
        color: #07131f;
        border: 2px solid #c6f432;
        border-radius: 999px;
        font-weight: 800;
        box-shadow: 0 10px 28px rgba(4,40,86,.22);
        transition: transform .18s, filter .18s;
    }
    .bm-cta-main:hover { transform: translateY(-2px); filter: brightness(1.04); }
    .bm-cta-main:active { transform: scale(.97); }
    .bm-cta-free {
        background: #fff;
        color: #000;
        border: 2px solid #fff;
        border-radius: 999px;
        font-weight: 800;
        box-shadow: 0 10px 26px rgba(4,40,86,.22);
        transition: transform .18s, filter .18s;
    }
    .bm-cta-free:hover { transform: translateY(-2px); filter: brightness(1.04); }
    .bm-cta-free:active { transform: scale(.97); }
    body.dark .bm-cta-main {
        background: #c6f432;
        color: #07131f;
        border-color: #c6f432;
    }
    .bm-cta-ghost {
        background: rgba(255,255,255,.14);
        color: #fff;
        border: 1.5px solid rgba(255,255,255,.65);
        border-radius: 999px;
        font-weight: 700;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        transition: background .18s, transform .18s;
    }
    .bm-cta-ghost:hover { background: rgba(255,255,255,.24); transform: translateY(-1px); }
    @media (prefers-reduced-motion: reduce) {
        .bm-hero::after, .bm-bg-bub, .bm-halo, .bm-sweat circle, .bm-glass-bubble { animation: none !important; }
    }
</style>
@endpush

@section('content')
<div class="bm-hero" id="bm-hero">
    <!-- Top Header: Brand + Color Swatches + Slide On/Off Dark/Light Toggle -->
    <header class="relative z-10 max-w-5xl w-full mx-auto flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="font-extrabold text-xl sm:text-2xl tracking-tight" style="font-family:'Anybody',system-ui,sans-serif;text-shadow:0 2px 10px rgba(4,40,86,.25)">BodyMaxxing</span>
        </div>

        <div class="flex items-center gap-3">
            <div class="bm-sw hidden sm:flex items-center gap-2" role="group" aria-label="Hero accent">
                <button type="button" data-sky="#38bdf8" style="background:#38bdf8" aria-label="Sky blue" aria-pressed="true"></button>
                <button type="button" data-sky="#ff6a1a" style="background:#ff6a1a" aria-label="Orange" aria-pressed="false"></button>
                <button type="button" data-sky="#a3e635" style="background:#a3e635" aria-label="Lime" aria-pressed="false"></button>
                <button type="button" data-sky="#ff5d9e" style="background:#ff5d9e" aria-label="Pink" aria-pressed="false"></button>
            </div>
            <button type="button" class="bm-switch" onclick="toggleBmTheme()" role="switch" aria-label="Toggle dark mode">
                <span class="bm-switch-knob" id="bm-knob">☀️</span>
            </button>
        </div>
    </header>

    <!-- Center Stage: Muscular Athlete + Floating Liquid Glass Bubbles -->
    <div class="relative z-10 flex-1 flex flex-col items-center justify-center my-4">
        <div class="relative w-full max-w-[460px] sm:max-w-[520px] mx-auto">
            <!-- Floating Liquid Glass Bubble: Calories -->
            <div class="bm-glass-bubble bm-b-cal">
                <span class="w-2.5 h-2.5 rounded-full bg-[#ff7a2f] shadow-[0_0_10px_#ff7a2f]"></span>
                <div class="leading-tight text-left">
                    <div class="text-[9.5px] uppercase tracking-wider font-bold opacity-85">Calories</div>
                    <div class="text-xs sm:text-sm font-extrabold">Track</div>
                </div>
            </div>

            <!-- Floating Liquid Glass Bubble: Hydration -->
            <div class="bm-glass-bubble bm-b-hyd">
                <span class="w-2.5 h-2.5 rounded-full bg-[#38bdf8] shadow-[0_0_10px_#38bdf8]"></span>
                <div class="leading-tight text-left">
                    <div class="text-[9.5px] uppercase tracking-wider font-bold opacity-85">Hydration</div>
                    <div class="text-xs sm:text-sm font-extrabold">Sync</div>
                </div>
            </div>

            <!-- Floating Liquid Glass Bubble: Workouts -->
            <div class="bm-glass-bubble bm-b-wrk">
                <span class="w-2.5 h-2.5 rounded-full bg-[#a5e94d] shadow-[0_0_10px_#a5e94d]"></span>
                <div class="leading-tight text-left">
                    <div class="text-[9.5px] uppercase tracking-wider font-bold opacity-85">Workouts</div>
                    <div class="text-xs sm:text-sm font-extrabold">Crush</div>
                </div>
            </div>

            <!-- Animated Muscular Athlete Pressing Barbell Overhead (exact screenshot proportions) -->
            <svg id="hero-man" viewBox="100 560 880 790" class="w-full h-[46svh] min-h-[290px] max-h-[440px] mx-auto" role="img" aria-label="Muscular athlete pressing a barbell overhead">
                <circle class="bm-halo" cx="550" cy="960" r="245"/>
                <circle class="bm-halo" cx="550" cy="960" r="245" style="animation-delay:-1.5s"/>
                <circle cx="550" cy="960" r="250" fill="rgba(255,255,255,.16)"/>
                <ellipse cx="550" cy="1322" rx="195" ry="18" fill="#04335a" opacity=".28"/>
                <g id="bm-legs" fill="#e59a6c" stroke="#a9603d" stroke-width="3"></g>
                <g id="bm-upper" stroke="#a9603d" stroke-width="3">
                    <path fill="#e59a6c" d="M525 865Q515 900 468 915Q478 990 515 1035L512 1075H588L585 1035Q622 990 632 915Q585 900 575 865Z"/>
                    <path fill="none" d="M478 958Q515 985 548 955Q585 985 622 958M550 920V1055M523 998H577M521 1024H579"/>
                    <path fill="#0b3f78" stroke="none" d="M505 1055H595L622 1125L566 1138L550 1100L534 1138L478 1125Z"/>
                </g>
                <g id="bm-head" stroke="#a9603d" stroke-width="3">
                    <circle cx="550" cy="828" r="48" fill="#e59a6c"/>
                    <path fill="#1b1410" stroke="none" d="M501 825Q500 772 550 772Q604 772 599 825Q585 797 550 800Q515 797 501 825Z"/>
                    <path fill="none" stroke="#1b1410" stroke-width="6" stroke-linecap="round" d="M525 824h14M561 824h14M535 852q15 10 30 0"/>
                </g>
                <g id="bm-arms" fill="#e59a6c" stroke="#a9603d" stroke-width="3"></g>
                <g id="bm-weight" stroke="#171b22" stroke-linecap="round">
                    <path d="M235 760H865" stroke-width="20"/>
                    <path d="M262 680V840M838 680V840" stroke-width="40"/>
                    <path d="M310 700V820M790 700V820" stroke-width="40"/>
                </g>
                <g id="bm-grips" fill="#e59a6c" stroke="#a9603d" stroke-width="3">
                    <circle cx="408" r="23"/>
                    <circle cx="692" r="23"/>
                </g>
                <g class="bm-sweat" fill="#fff">
                    <circle cx="482" cy="830" r="7"/>
                    <circle cx="622" cy="845" r="6"/>
                </g>
            </svg>
        </div>

        <!-- Mobile Color Swatches -->
        <div class="bm-sw flex sm:hidden items-center gap-2.5 mt-1" role="group" aria-label="Hero accent">
            <button type="button" data-sky="#38bdf8" style="background:#38bdf8" aria-label="Sky blue" aria-pressed="true"></button>
            <button type="button" data-sky="#ff6a1a" style="background:#ff6a1a" aria-label="Orange" aria-pressed="false"></button>
            <button type="button" data-sky="#a3e635" style="background:#a3e635" aria-label="Lime" aria-pressed="false"></button>
            <button type="button" data-sky="#ff5d9e" style="background:#ff5d9e" aria-label="Pink" aria-pressed="false"></button>
        </div>
    </div>

    <!-- Bottom CTA Footer -->
    <div class="relative z-10 max-w-md w-full mx-auto text-center space-y-3 pb-2">
        <p class="text-sm sm:text-base font-semibold leading-snug" style="text-shadow:0 1px 10px rgba(4,40,86,.35)">
            Track calories, sync your water, crush your workouts &amp; run your gym. All in one app.
        </p>

        <a href="{{ route('member.login') }}" class="bm-cta-main w-full py-3.5 px-6 text-base inline-flex items-center justify-center gap-2">
            Enter Gym Members <span>›››</span>
        </a>

        <a href="{{ route('member.signup') }}" class="bm-cta-free w-full py-3.5 px-6 text-base inline-flex items-center justify-center gap-2">
            No gym? Start free home workout <span>→</span>
        </a>

        <div class="grid grid-cols-2 gap-2.5">
            <a href="{{ route('register') }}" class="bm-cta-ghost py-3 px-4 text-sm inline-flex items-center justify-center">Register Gym</a>
            <a href="{{ route('login') }}" class="bm-cta-ghost py-3 px-4 text-sm inline-flex items-center justify-center">Owner Sign In</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Update slide switch icon on load & click
const syncKnob = () => {
    const k = document.getElementById('bm-knob');
    if (k) k.textContent = document.body.classList.contains('dark') ? '🌙' : '☀️';
};
const _origToggle = window.toggleBmTheme;
window.toggleBmTheme = function() { _origToggle(); syncKnob(); };
syncKnob();

// Hero accent color swatches
const swBtns = document.querySelectorAll('[data-sky]');
function applySky(c) {
    document.documentElement.style.setProperty('--bm-sky', c);
    swBtns.forEach(b => b.setAttribute('aria-pressed', b.dataset.sky === c ? 'true' : 'false'));
    try { localStorage.setItem('bm_hero_color', c); } catch (e) {}
}
swBtns.forEach(b => b.addEventListener('click', () => applySky(b.dataset.sky)));
try { applySky(localStorage.getItem('bm_hero_color') || '#38bdf8'); } catch (e) {}

// Muscular overhead press animation (matching index (1).html)
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
const el = id => document.getElementById(id);
function muscle(x1, y1, x2, y2, w1, l, r, w2) {
    const dx = x2 - x1, dy = y2 - y1, n = Math.hypot(dx, dy) || 1;
    const px = -dy / n, py = dx / n;
    const p = (t, w) => (x1 + dx * t + px * w) + ' ' + (y1 + dy * t + py * w);
    return `<path d="M${p(0,w1)}Q${p(.45,l)} ${p(1,w2)}Q${p(1.12,0)} ${p(1,-w2)}Q${p(.45,-r)} ${p(0,-w1)}Q${p(-.12,0)} ${p(0,w1)}Z"/>`;
}
(function lift(ms) {
    const t = calm ? 0.5 : (1 - Math.cos(ms / 440)) / 2;
    const d = (1 - t) * 24, y = 765 - t * 120 + d * 0.3, ex = 30 * t, ey = 905 - 95 * t + d;
    let legs = '', arms = '';
    [-1, 1].forEach(k => {
        const kx = 550 + k * (72 + d), ky = 1192 + d * 0.4;
        legs += muscle(550 + k * 32, 1090 + d, kx, ky, 34, 54, 48, 20)
            + muscle(kx, ky, 550 + k * 88, 1305, 22, 38, 32, 11)
            + `<rect x="${550 + k * 88 - 28}" y="1298" width="56" height="24" rx="10" fill="#fff"/>`;
        const sx = 550 + k * 78, sy = 930 + d, x = 550 + k * (142 - ex), hx = 550 + k * 142;
        arms += muscle(sx, sy, x, ey, 26, 44, 34, 19)
            + muscle(x, ey, hx, y, 20, 34, 28, 13)
            + `<circle cx="${sx}" cy="${sy}" r="36"/>`;
    });
    el('bm-legs').innerHTML = legs;
    el('bm-arms').innerHTML = arms;
    el('bm-upper').setAttribute('transform', `translate(0 ${d})`);
    el('bm-head').setAttribute('transform', `translate(0 ${d})`);
    el('bm-weight').setAttribute('transform', `translate(0 ${y - 760})`);
    el('bm-grips').setAttribute('transform', `translate(0 ${y})`);
    if (!calm) requestAnimationFrame(lift);
})(0);

// Drifting background glass bubbles
if (!calm) {
    const hero = el('bm-hero');
    for (let i = 0; i < 12; i++) {
        const b = document.createElement('i'), n = 10 + Math.random() * 34;
        b.className = 'bm-bg-bub';
        b.style.cssText = `left:${Math.random() * 100}%;width:${n}px;height:${n}px;animation-duration:${6 + Math.random() * 8}s;animation-delay:-${Math.random() * 10}s`;
        hero.appendChild(b);
    }
}
</script>
@endpush

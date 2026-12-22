<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'BodyMaxxing')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/svg+xml" href="/icon.svg">
    <meta name="theme-color" content="#38bdf8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wght@700;900&family=Figtree:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Figtree', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'] },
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
            --o:#0663a8;
            --sky:#38bdf8;
            --ink:#07131f;
            --mute:#456079;
            --soft:#e7f6ff;
            --card:#ffffff;
            --line:rgba(7,19,31,.10);
            --bg:#38bdf8;
            color-scheme:light;
        }
        *{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
        body{
            min-height:100vh;
            background:radial-gradient(circle at 50% 18%,rgba(255,255,255,.52),transparent 54%),#38bdf8 fixed;
            color:var(--ink);
            font:14.5px/1.5 'Figtree',system-ui,-apple-system,sans-serif;
            font-variant-numeric:tabular-nums;
            margin:0;
        }
        h1,h2,h3{font-family:'Anybody',system-ui,sans-serif}
        body:before{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background:
                linear-gradient(rgba(255,255,255,.26) 2px,transparent 2px) 0 0/100% 48px,
                linear-gradient(90deg,rgba(255,255,255,.26) 2px,transparent 2px) 50% 0/72px 100%;
            transform:perspective(420px) rotateX(60deg);transform-origin:bottom;
            -webkit-mask:linear-gradient(transparent 52%,#000 90%);mask:linear-gradient(transparent 52%,#000 90%);
        }
        body.dark{
            --ink:#f5f5f7;--mute:#a1a1aa;--soft:#18181b;--card:#0e0e10;--line:rgba(255,255,255,.11);--bg:#000000;
            background:#000000;color-scheme:dark;
        }
        body.dark:before{opacity:0}
        .card{
            background:rgba(255,255,255,.92);
            border:1.5px solid #fff;
            border-radius:26px;
            box-shadow:0 14px 36px rgba(6,52,84,.14);
            backdrop-filter:blur(18px) saturate(1.4);
            -webkit-backdrop-filter:blur(18px) saturate(1.4);
        }
        body.dark .card{
            background:#0e0e10;
            border-color:rgba(255,255,255,.10);
            box-shadow:0 4px 20px rgba(0,0,0,.55);
        }
        .glass-nav{
            background:rgba(255,255,255,.92);
            border-color:#fff;
            box-shadow:0 10px 30px rgba(6,52,84,.16);
            backdrop-filter:blur(20px) saturate(1.5);
            -webkit-backdrop-filter:blur(20px) saturate(1.5);
        }
        body.dark .glass-nav{
            background:rgba(8,8,10,.92);
            border-color:rgba(255,255,255,.10);
            box-shadow:0 8px 28px rgba(0,0,0,.65);
        }
        .bento-orange{
            background:#ff6a1a;color:#fff;
            border:1.5px solid rgba(255,255,255,.45);border-radius:24px;
            box-shadow:0 12px 28px rgba(255,106,26,.28);
        }
        .bento-blue{
            background:linear-gradient(165deg,#0a5b8c,#063454);color:#fff;
            border:1.5px solid rgba(255,255,255,.35);border-radius:24px;
            box-shadow:0 12px 28px rgba(6,52,84,.28);
        }
        .bento-lime{
            background:#c6f432;color:#07131f;
            border:1.5px solid rgba(255,255,255,.65);border-radius:24px;
            box-shadow:0 12px 26px rgba(154,205,22,.26);
        }
        .input-gb{
            width:100%;min-height:46px;background:var(--card);border:1.5px solid var(--line);
            color:var(--ink);border-radius:16px;padding:0.65rem 0.9rem;font-size:14px;outline:none;font-weight:600;
            transition:border-color .15s,box-shadow .15s;
        }
        .input-gb:focus{border-color:#0663a8;box-shadow:0 0 0 3px rgba(6,99,168,.18)}
        .btn-primary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:46px;
            background:#07131f;color:#fff;font-weight:800;font-size:14px;border-radius:999px;padding:.65rem 1.25rem;
            border:1.5px solid #07131f;box-shadow:0 8px 20px rgba(7,19,31,.22);
            transition:transform .14s,opacity .15s;cursor:pointer;white-space:nowrap;
        }
        body.dark .btn-primary{background:#fff;color:#000;border-color:#fff}
        .btn-primary:hover{transform:translateY(-1px)}.btn-primary:active{transform:scale(.97)}
        .btn-secondary{
            display:inline-flex;align-items:center;justify-content:center;gap:.45rem;min-height:46px;
            background:rgba(255,255,255,.92);color:var(--ink);font-weight:700;font-size:14px;border-radius:999px;padding:.55rem 1.05rem;
            border:1.5px solid var(--line);transition:transform .12s,background .15s,border-color .15s;cursor:pointer;white-space:nowrap;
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
           THEME 2: LIQUID VELVET (True Liquid Glass — Light & Dark)
           ========================================================= */
        @keyframes bmVelvetDrift{
            0%{transform:translate3d(0,0,0) scale(1)}
            50%{transform:translate3d(-3%,2.5%,0) scale(1.08)}
            100%{transform:translate3d(3%,-2.5%,0) scale(1.04)}
        }
        @keyframes bmRibsShimmer{
            0%{background-position:0 0}
            100%{background-position:72px 0}
        }
        /* --- LIGHT MODE (Pearl Lavender Liquid Glass) --- */
        body[data-theme="velvet"],
        body[data-theme="cyber"]{
            --o:#8a35f5;
            --ink:#220656;
            --mute:#5a3b8c;
            --soft:rgba(255,255,255,.42);
            --card:rgba(255,255,255,.48);
            --line:rgba(255,255,255,.78);
            --bg:#eee5ff;
            background:linear-gradient(135deg,#f5efff 0%,#e3d2ff 36%,#cfb2ff 72%,#ede2ff 100%) fixed;
            color:#220656;
            color-scheme:light;
        }
        body[data-theme="velvet"]:before,
        body[data-theme="cyber"]:before{
            opacity:1;
            background:
                radial-gradient(circle at 18% 18%,rgba(196,105,255,.52),transparent 36%),
                radial-gradient(circle at 82% 20%,rgba(130,80,255,.44),transparent 38%),
                radial-gradient(circle at 72% 84%,rgba(232,121,249,.42),transparent 38%),
                radial-gradient(circle at 16% 82%,rgba(255,255,255,.85),transparent 36%);
            animation:bmVelvetDrift 14s ease-in-out infinite alternate;
        }
        body[data-theme="velvet"]:after,
        body[data-theme="cyber"]:after{
            content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
            background-image:repeating-linear-gradient(
                90deg,
                rgba(255,255,255,.42) 0px,
                rgba(255,255,255,.06) 2px,
                rgba(98,38,200,.10) 5px,
                rgba(255,255,255,.12) 7px,
                transparent 10px
            );
            background-size:72px 100%;
            animation:bmRibsShimmer 24s linear infinite;
            opacity:.72;
        }
        /* --- DARK MODE (Exact Screenshot Royal Indigo Fluted Glass) --- */
        body[data-theme="velvet"].dark,
        body[data-theme="cyber"].dark{
            --o:#c86bff;
            --ink:#f8f4ff;
            --mute:rgba(235,222,255,.78);
            --soft:rgba(255,255,255,.12);
            --card:rgba(255,255,255,.13);
            --line:rgba(255,255,255,.26);
            --bg:#320892;
            background:linear-gradient(135deg,#210465 0%,#4611b2 42%,#6821e0 72%,#31088a 100%) fixed;
            color:#f8f4ff;
            color-scheme:dark;
        }
        body[data-theme="velvet"].dark:before,
        body[data-theme="cyber"].dark:before{
            opacity:1;
            background:
                radial-gradient(circle at 22% 16%,rgba(220,126,255,.55),transparent 36%),
                radial-gradient(circle at 80% 24%,rgba(160,78,255,.48),transparent 38%),
                radial-gradient(circle at 68% 82%,rgba(238,140,255,.32),transparent 36%),
                radial-gradient(circle at 12% 84%,rgba(54,8,150,.72),transparent 42%);
        }
        body[data-theme="velvet"].dark:after,
        body[data-theme="cyber"].dark:after{
            background-image:repeating-linear-gradient(
                90deg,
                rgba(255,255,255,.15) 0px,
                rgba(255,255,255,.02) 2px,
                rgba(18,2,58,.30) 5px,
                rgba(255,255,255,.04) 7px,
                transparent 10px
            );
            opacity:.95;
        }
        /* --- TRUE LIQUID GLASS CARDS (Specular Rim + Inner Sheen + Heavy Blur) --- */
        body[data-theme="velvet"] .card,
        body[data-theme="cyber"] .card{
            background:linear-gradient(145deg,rgba(255,255,255,.56) 0%,rgba(255,255,255,.22) 52%,rgba(220,185,255,.30) 100%);
            border-top:1.5px solid rgba(255,255,255,.95);
            border-left:1.5px solid rgba(255,255,255,.80);
            border-right:1px solid rgba(255,255,255,.42);
            border-bottom:1px solid rgba(155,95,255,.22);
            border-radius:26px;
            box-shadow:
                inset 0 2px 2px rgba(255,255,255,.82),
                inset 0 24px 36px -22px rgba(255,255,255,.65),
                inset 0 -10px 24px -14px rgba(118,46,230,.18),
                0 18px 42px rgba(68,18,160,.16);
            backdrop-filter:blur(28px) saturate(1.9);
            -webkit-backdrop-filter:blur(28px) saturate(1.9);
        }
        body[data-theme="velvet"].dark .card,
        body[data-theme="cyber"].dark .card{
            background:linear-gradient(145deg,rgba(255,255,255,.22) 0%,rgba(255,255,255,.07) 48%,rgba(198,118,255,.15) 100%);
            border-top:1.5px solid rgba(255,255,255,.58);
            border-left:1.5px solid rgba(255,255,255,.38);
            border-right:1px solid rgba(255,255,255,.16);
            border-bottom:1px solid rgba(255,255,255,.10);
            box-shadow:
                inset 0 2px 2px rgba(255,255,255,.44),
                inset 0 22px 34px -20px rgba(255,255,255,.24),
                inset 0 -12px 26px -14px rgba(32,4,90,.48),
                0 20px 46px rgba(16,2,54,.44);
        }
        body[data-theme="velvet"] .glass-nav,
        body[data-theme="cyber"] .glass-nav{
            background:linear-gradient(180deg,rgba(255,255,255,.58),rgba(235,220,255,.42));
            border-color:rgba(255,255,255,.78);
            box-shadow:inset 0 1.5px 1px rgba(255,255,255,.85),0 14px 36px rgba(68,18,160,.16);
            backdrop-filter:blur(30px) saturate(1.9);
            -webkit-backdrop-filter:blur(30px) saturate(1.9);
        }
        body[data-theme="velvet"].dark .glass-nav,
        body[data-theme="cyber"].dark .glass-nav{
            background:linear-gradient(180deg,rgba(98,32,208,.56),rgba(48,10,124,.66));
            border-color:rgba(255,255,255,.30);
            box-shadow:inset 0 1.5px 1px rgba(255,255,255,.38),0 16px 38px rgba(16,2,54,.46);
        }
        body[data-theme="velvet"] .bento-orange,
        body[data-theme="cyber"] .bento-orange{
            background:linear-gradient(180deg,#e492ff 0%,#a24af7 46%,#651cd3 100%);
            border-top:1.5px solid rgba(255,255,255,.78);
            border-left:1px solid rgba(255,255,255,.48);
            border-right:1px solid rgba(255,255,255,.22);
            border-bottom:1px solid rgba(64,12,150,.35);
            border-radius:22px;color:#fff;
            box-shadow:inset 0 3px 5px rgba(255,255,255,.65),inset 0 -4px 10px rgba(48,8,118,.42),0 14px 30px rgba(154,68,255,.44);
        }
        body[data-theme="velvet"] .bento-blue,
        body[data-theme="cyber"] .bento-blue{
            background:linear-gradient(180deg,#8c9dff 0%,#5242f2 48%,#2f10a1 100%);
            border-top:1.5px solid rgba(255,255,255,.68);
            border-left:1px solid rgba(255,255,255,.40);
            border-radius:22px;color:#fff;
            box-shadow:inset 0 3px 5px rgba(255,255,255,.52),inset 0 -4px 10px rgba(28,10,110,.4),0 14px 30px rgba(68,46,216,.38);
        }
        body[data-theme="velvet"] .bento-lime,
        body[data-theme="cyber"] .bento-lime{
            background:linear-gradient(180deg,#fff 0%,#e8ccff 48%,#be82ff 100%);
            color:#280860;
            border-top:1.5px solid #fff;
            border-left:1px solid rgba(255,255,255,.9);
            border-radius:22px;
            box-shadow:inset 0 3px 5px rgba(255,255,255,.92),0 14px 30px rgba(156,92,248,.30);
        }
        /* Signature glossy liquid droplet pill CTA */
        body[data-theme="velvet"] .btn-primary,
        body[data-theme="cyber"] .btn-primary{
            background:linear-gradient(180deg,#eba0ff 0%,#a64df8 44%,#6c20d8 100%);
            border-top:1.5px solid rgba(255,255,255,.82);
            border-left:1px solid rgba(255,255,255,.48);
            border-right:1px solid rgba(255,255,255,.26);
            border-bottom:1px solid rgba(58,10,136,.42);
            border-radius:999px;color:#fff;font-weight:600;
            box-shadow:inset 0 3px 5px rgba(255,255,255,.72),inset 0 -4px 8px rgba(48,8,118,.44),0 12px 28px rgba(162,72,255,.48);
        }
        body[data-theme="velvet"] .btn-primary:hover,
        body[data-theme="cyber"] .btn-primary:hover{filter:brightness(1.06)}
        body[data-theme="velvet"] .btn-secondary,
        body[data-theme="cyber"] .btn-secondary{
            background:linear-gradient(180deg,rgba(255,255,255,.68),rgba(255,255,255,.32));
            border-top:1px solid #fff;border-left:1px solid rgba(255,255,255,.85);
            border-right:1px solid rgba(155,95,255,.22);border-bottom:1px solid rgba(155,95,255,.22);
            border-radius:14px;color:#280860;
            box-shadow:inset 0 1.5px 1px rgba(255,255,255,.88),0 6px 16px rgba(68,18,160,.10);
            backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
        }
        body[data-theme="velvet"].dark .btn-secondary,
        body[data-theme="cyber"].dark .btn-secondary{
            background:linear-gradient(180deg,rgba(255,255,255,.20),rgba(255,255,255,.08));
            border-top:1px solid rgba(255,255,255,.52);border-left:1px solid rgba(255,255,255,.34);
            border-right:1px solid rgba(255,255,255,.14);border-bottom:1px solid rgba(255,255,255,.10);
            color:#f8f4ff;
            box-shadow:inset 0 1.5px 1px rgba(255,255,255,.34),0 6px 18px rgba(16,2,54,.28);
        }
        body[data-theme="velvet"] .input-gb,
        body[data-theme="cyber"] .input-gb{
            background:rgba(255,255,255,.46);
            border:1px solid rgba(255,255,255,.82);
            border-radius:14px;color:#220656;
            box-shadow:inset 0 1px 3px rgba(68,18,160,.10);
            backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
        }
        body[data-theme="velvet"].dark .input-gb,
        body[data-theme="cyber"].dark .input-gb{
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.24);
            color:#f8f4ff;
            box-shadow:inset 0 1px 3px rgba(18,2,58,.24);
        }
        body[data-theme="velvet"].dark .input-gb::placeholder,
        body[data-theme="cyber"].dark .input-gb::placeholder{color:rgba(235,222,255,.60)}
        body[data-theme="velvet"] select.input-gb option,
        body[data-theme="cyber"] select.input-gb option{background:#f3eaff;color:#220656}
        body[data-theme="velvet"].dark select.input-gb option,
        body[data-theme="cyber"].dark select.input-gb option{background:#3b0ca3;color:#f8f4ff}
        body[data-theme="velvet"] .badge-lime,
        body[data-theme="cyber"] .badge-lime{
            background:linear-gradient(180deg,rgba(255,255,255,.78),rgba(232,208,255,.55));
            color:#4a12b2;border:1px solid rgba(255,255,255,.92);border-radius:999px;
            box-shadow:inset 0 1px 1px #fff,0 4px 12px rgba(98,38,200,.14);
        }
        body[data-theme="velvet"].dark .badge-lime,
        body[data-theme="cyber"].dark .badge-lime{
            background:linear-gradient(180deg,rgba(255,255,255,.22),rgba(255,255,255,.10));
            color:#f8f4ff;border:1px solid rgba(255,255,255,.38);
            box-shadow:inset 0 1px 1px rgba(255,255,255,.38);
        }
        body[data-theme="velvet"].dark .badge-green,
        body[data-theme="cyber"].dark .badge-green{
            background:rgba(238,215,255,.18);color:#f8f4ff;border:1px solid rgba(255,255,255,.34);
        }
        body[data-theme="velvet"] h1,
        body[data-theme="cyber"] h1{letter-spacing:-.025em}
        body[data-theme="velvet"] dialog#bm-theme-modal,
        body[data-theme="cyber"] dialog#bm-theme-modal{
            background:linear-gradient(155deg,rgba(255,255,255,.88),rgba(232,214,255,.85));
            border:1.5px solid #fff;border-radius:28px;
            backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
        }
        body[data-theme="velvet"].dark dialog#bm-theme-modal,
        body[data-theme="cyber"].dark dialog#bm-theme-modal{
            background:linear-gradient(155deg,rgba(98,32,212,.92),rgba(44,8,120,.94));
            border:1.5px solid rgba(255,255,255,.34);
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
    const th = (localStorage.getItem('bm_theme') === 'cyber' ? 'velvet' : localStorage.getItem('bm_theme')) || 'sky';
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
                    ['route' => 'admin.meals', 'label' => 'Meals & Diet', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                    ['route' => 'admin.ecosystem', 'label' => 'Ecosystem', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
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
                    ['route' => 'owner.growth', 'label' => 'Growth Hub', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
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
                            <span class="w-2.5 h-2.5 rounded-full bg-[#b85cff]"></span>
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
        id: 'velvet',
        name: 'Liquid Velvet',
        tag: 'Liquid Glass',
        desc: 'Fluted violet glass, royal indigo gradients & glossy orchid pills.',
        preview: 'background:repeating-linear-gradient(90deg,rgba(255,255,255,.12) 0 2px,transparent 2px 5px),radial-gradient(circle at 25% 25%,#d880ff,#5a1bd0 60%,#2c077a);border:1.5px solid rgba(255,255,255,.45);',
        dots: ['#df88ff', '#8b3bf5', '#f3e4ff'],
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

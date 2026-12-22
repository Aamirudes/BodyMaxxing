<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>BodyMaxxing</title>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.json">
<link rel="icon" type="image/svg+xml" href="/icon.svg">
<meta name="theme-color" content="#38bdf8">
<meta name="apple-mobile-web-app-capable" content="yes">
<link href="https://fonts.googleapis.com/css2?family=Anybody:wght@700;900&family=Figtree:wght@400;600;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
<script src="/js/exercise-demo.js?v=2"></script>
<script src="/js/ecosystem.js?v=1"></script>
<style>
@property --v{syntax:'<number>';inherits:false;initial-value:0}
:root{--o:#0663a8;--sky:#38bdf8;--deep:#063454;--ink:#07131f;--mute:#456079;--soft:#e7f6ff;--card:#ffffff;--line:rgba(7,19,31,.10);color-scheme:light}
*{box-sizing:border-box;margin:0;-webkit-tap-highlight-color:transparent}
body{min-height:100vh;background:radial-gradient(circle at 50% 18%,rgba(255,255,255,.55),transparent 54%),var(--sky) fixed;color:var(--ink);font:15px/1.45 'Figtree',system-ui,-apple-system,sans-serif;padding:env(safe-area-inset-top) 16px calc(108px + env(safe-area-inset-bottom));font-variant-numeric:tabular-nums;overflow-x:hidden;transition:background .45s ease}
main{max-width:480px;margin:auto}h1,h2,.bento b{font-family:'Anybody',system-ui,sans-serif;letter-spacing:-.025em}h1{font-size:30px;font-weight:900;margin:20px 2px 14px}h2{font-size:16px;font-weight:900;margin-bottom:10px}
body:not(.dark):not([data-theme="velvet"]):not([data-theme="solar"]) #app>h1,
body:not(.dark):not([data-theme="velvet"]):not([data-theme="solar"]) .head h1,
body:not(.dark):not([data-theme="velvet"]):not([data-theme="solar"]) .head p{color:#fff;text-shadow:0 2px 12px rgba(4,51,90,.32)}
.g{background:rgba(255,255,255,.92);border:1.5px solid #fff;border-radius:26px;padding:18px;margin-bottom:12px;box-shadow:0 14px 36px rgba(6,52,84,.14)}dialog .g{box-shadow:none}
.row{display:flex;gap:10px;align-items:center;justify-content:space-between;margin:9px 0;flex-wrap:wrap}.row label{flex:1;margin:0}small,.m{color:var(--mute)}
button,input,select,textarea{font:inherit;color:var(--ink);min-height:46px;border-radius:999px;border:1.5px solid var(--line);background:var(--soft);padding:9px 16px}
button{font-weight:800;transition:transform .16s,box-shadow .16s;cursor:pointer}button:active{transform:scale(.95)}input,select,textarea{width:100%;min-width:0;background:#fff;border-radius:16px;font-weight:600}
.p,[data-a=start]{background:#07131f;border-color:#07131f;color:#fff;box-shadow:0 8px 20px rgba(7,19,31,.20)}
.enter>*{animation:rise .32s ease-out backwards}@keyframes rise{from{opacity:0;transform:translateY(12px)}}
.head{display:flex;justify-content:space-between;align-items:center;padding-top:12px}.head button{border-radius:50%;width:46px;background:#fff;color:#0663a8;border:0;padding:0;box-shadow:0 6px 18px rgba(6,52,84,.18)}
.syncpill{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:800;padding:4px 10px;border-radius:999px;background:#fff;border:1.5px solid #fff;color:#0663a8;text-shadow:none}
.days{display:flex;gap:6px;margin-bottom:14px}.days button{flex:1;padding:8px 0;font-size:11px;border-radius:18px;background:rgba(255,255,255,.88);border:1.5px solid #fff;box-shadow:0 6px 16px rgba(6,52,84,.10)}.days b{display:block;font-size:17px;font-family:'Anybody',sans-serif;font-weight:900}.days .on{background:#07131f;border-color:#07131f;color:#fff}
.bento{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;grid-auto-flow:dense}
.bento>*{border-radius:26px;padding:16px;text-align:left;background:rgba(255,255,255,.94);border:1.5px solid #fff;box-shadow:0 14px 32px rgba(6,52,84,.14)}.bento b{display:block;font-size:24px;font-weight:900}.bento small{color:inherit;font-weight:600}
.tall{grid-row:span 2}.wide{grid-column:span 2}
.g.macros{background:rgba(255,255,255,.96)!important;color:#07131f!important;border:1.5px solid #fff;box-shadow:0 12px 30px rgba(6,52,84,.14);display:grid;grid-template-columns:repeat(3,1fr);text-align:center}
.g.macros>div{font-size:12px;font-weight:700;color:#456079}
.g.macros b{display:block;font-size:22px;font-family:'Anybody',sans-serif;font-weight:900;color:#07131f;margin-top:2px}
body.dark .g.macros{background:#0e0e10!important;border-color:#27272a!important;color:#f5f5f7!important}
body.dark .g.macros>div{color:#a1a1aa}
body.dark .g.macros b{color:#fff}
body[data-theme="velvet"]:not(.dark) .g.macros{background:rgba(255,255,255,.65)!important;color:#220656!important}
body[data-theme="velvet"]:not(.dark) .g.macros b{color:#220656}
body[data-theme="velvet"].dark .g.macros{background:rgba(255,255,255,.16)!important;border-color:rgba(255,255,255,.32)!important;color:#f8f4ff!important}
body[data-theme="velvet"].dark .g.macros>div{color:rgba(235,222,255,.78)}
body[data-theme="velvet"].dark .g.macros b{color:#fff}
body[data-theme="solar"]:not(.dark) .g.macros{background:#fffaf0!important;border:2.5px solid #161310!important;box-shadow:4px 4px 0 #161310!important;color:#161310!important}
body[data-theme="solar"]:not(.dark) .g.macros b{color:#161310}
.bento .or{background:#ff6a1a;border-color:rgba(255,255,255,.5);color:#fff;box-shadow:0 14px 30px rgba(255,106,26,.28)}.bento .bl{background:linear-gradient(165deg,#0a5b8c,#063454);color:#fff;border-color:rgba(255,255,255,.4);box-shadow:0 14px 30px rgba(6,52,84,.30)}.bento .gn{background:#c6f432;color:#07131f;border-color:rgba(255,255,255,.7);box-shadow:0 14px 30px rgba(154,205,22,.28)}
.ring{width:112px;height:112px;border-radius:50%;margin:14px auto;display:grid;place-items:center;background:conic-gradient(#07131f calc(var(--v)*1%),rgba(255,255,255,.4) 0);animation:fill 1s ease-out}@keyframes fill{from{--v:0}}
.ring div{width:92px;height:92px;border-radius:50%;background:#fff;color:#07131f;display:grid;place-content:center;text-align:center}
.glass{width:74px;height:96px;margin:14px auto;border:3px solid #fff;border-top:0;border-radius:6px 6px 20px 20px;display:flex;align-items:flex-end;overflow:hidden;background:#ffffff26}.glass i{width:100%;background:var(--sky)}
.bar{height:8px;background:var(--soft);border-radius:99px;overflow:hidden}.bar i{display:block;height:100%;background:#0663a8;border-radius:99px}
.macros{display:grid;grid-template-columns:repeat(3,1fr);text-align:center}.macros b{display:block;font-size:22px;font-family:'Anybody',sans-serif;font-weight:900}
.tiles{display:grid;grid-template-columns:repeat(auto-fit,minmax(86px,1fr));gap:9px;margin:9px 0}.tiles button{padding:11px 5px;font-size:12px;line-height:1.3;border-radius:20px;background:rgba(255,255,255,.92);border:1.5px solid #fff;box-shadow:0 8px 18px rgba(6,52,84,.10)}.tiles .p{background:#07131f;border-color:#07131f;color:#fff}.tiles small{color:var(--mute)}
.pic{display:block;font-size:28px;height:38px}.pic img{width:38px;height:38px;border-radius:12px;object-fit:cover}
.chip{display:inline-block;font-size:11px;font-weight:800;padding:4px 10px;border-radius:999px;background:#e7f6ff;color:#063454;border:1px solid rgba(6,52,84,.10)}
.chip.ok{background:#dcfce7;color:#166534;border-color:#86efac}.chip.bad{background:#fee2e2;color:#991b1b;border-color:#fca5a5}.chip.lime{background:#c6f432;color:#07131f;border-color:#c6f432}
.store{display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:stretch}.pcard{background:var(--card);border:1px solid var(--line);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;cursor:pointer;transition:transform .14s,border-color .14s;text-align:left;padding:0;min-width:0;user-select:none}.pcard:active{transform:scale(.97)}.pcard:hover{border-color:var(--o)}.pcard .pimg{width:100%;height:156px;flex-shrink:0;background:#fff;display:flex;align-items:center;justify-content:center;padding:10px;border-bottom:1px solid var(--line);overflow:hidden}.pcard .pimg img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;display:block}body.dark .pcard .pimg{background:#182b43}.pcard .pb{padding:10px 11px 11px;flex:1;display:flex;flex-direction:column;gap:3px;width:100%;min-width:0}.pcard .pbtn{margin-top:auto;padding:8px 10px;border-radius:11px;font-size:12px;font-weight:700;text-align:center;background:var(--o);color:#fff}
.pcard .pbtn.out{background:var(--soft);color:var(--mute)}
.ord-card{background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:12px;margin-top:8px}
.ord-top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px}
.ord-code{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;font-weight:800;letter-spacing:.04em;background:var(--card);border:1px solid var(--line);padding:3px 8px;border-radius:8px;color:var(--ink)}
.chip.warn{background:#fef3c7;color:#92400e;border-color:#fcd34d}
.chip.info{background:#dbeafe;color:#1e40af;border-color:#93c5fd}
/* 70vh bottom-to-top quick-view & checkout sheet */
#pSheet{position:fixed;inset:auto 0 0 0;margin:0 auto;width:100%;max-width:480px;height:70vh;max-height:70vh;border:0;border-radius:26px 26px 0 0;padding:0;background:var(--card);color:var(--ink);box-shadow:0 -12px 40px rgba(15,31,51,.26);overflow:hidden}
#pSheet[open]{display:flex;flex-direction:column;animation:pSheetUp .28s cubic-bezier(.22,1,.36,1)}
#pSheet::backdrop{background:rgba(9,21,36,.58);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
@keyframes pSheetUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
.ps-handle{width:40px;height:4px;border-radius:99px;background:var(--line);margin:10px auto 4px;flex-shrink:0}
.ps-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:6px 18px 10px;border-bottom:1px solid var(--line);flex-shrink:0}
.ps-head b{font-size:15px;letter-spacing:-.01em}
.ps-close{min-height:36px;width:36px;padding:0;border-radius:99px;background:var(--soft);border:1px solid var(--line);color:var(--ink);font-size:18px;line-height:1;display:grid;place-items:center;flex-shrink:0}
.ps-body{flex:1;overflow-y:auto;-webkit-overflow-scrolling:touch;padding:14px 18px 18px}
.ps-foot{padding:12px 18px calc(12px + env(safe-area-inset-bottom));border-top:1px solid var(--line);background:var(--card);display:flex;gap:8px;align-items:center;flex-shrink:0}
.ps-hero{width:100%;height:230px;flex-shrink:0;border-radius:18px;overflow:hidden;background:#fff;display:flex;align-items:center;justify-content:center;padding:12px;margin-bottom:12px;border:1px solid var(--line)}
.ps-hero img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;display:block}
body.dark .ps-hero{background:#182b43}
.ps-meta{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:6px}
.ps-price{font-size:26px;font-weight:800;color:var(--o);letter-spacing:-.02em}
.ps-desc{font-size:13.5px;color:var(--mute);line-height:1.5;margin-top:8px}
.ps-box{background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:12px;margin-top:12px}
.ps-qty{display:inline-flex;align-items:center;gap:6px;background:var(--soft);border:1px solid var(--line);border-radius:12px;padding:4px}
.ps-qty button{min-height:34px;width:34px;padding:0;border-radius:9px;background:var(--card);border:1px solid var(--line);font-size:18px;line-height:1}
.ps-qty span{min-width:26px;text-align:center;font-weight:800;font-size:15px}
.ps-vars{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.ps-vars button{min-height:36px;padding:6px 12px;font-size:12px;border-radius:10px;background:var(--card)}
.ps-vars button.on{background:var(--o);border-color:var(--o);color:#fff}
.ps-pay{display:flex;align-items:flex-start;gap:10px;padding:12px;border-radius:14px;border:1.5px solid var(--line);background:var(--card);cursor:pointer;margin-top:8px;width:100%;text-align:left;min-height:0}
.ps-pay.on{border-color:var(--o);background:rgba(232,89,12,.06)}
.ps-pay-dot{width:18px;height:18px;border-radius:99px;border:2px solid var(--line);margin-top:2px;flex-shrink:0;display:grid;place-items:center}
.ps-pay.on .ps-pay-dot{border-color:var(--o)}
.ps-pay.on .ps-pay-dot:after{content:"";width:8px;height:8px;border-radius:99px;background:var(--o)}
body.dark .ps-pay.on{background:rgba(232,89,12,.14)}
body.dark #pSheet{background:#112034}
body.dark .ps-foot{background:#112034}
nav{position:fixed;z-index:5;left:12px;right:12px;bottom:calc(10px + env(safe-area-inset-bottom));max-width:480px;margin:auto;display:flex;background:var(--card);border:1px solid var(--line);border-radius:24px;padding:6px;box-shadow:0 8px 24px #0b5cad26}
nav button{flex:1;min-width:0;background:none;border:0;color:var(--mute);font-size:11px;padding:6px 0}nav svg{display:block;margin:0 auto 2px}nav .on{background:var(--o);color:#fff}
dialog{color:var(--ink);background:var(--card);border:0;border-radius:26px 26px 0 0;width:100%;max-width:480px;margin:auto auto 0;padding:22px;max-height:86vh;overflow-y:auto}dialog[open]{animation:up .3s ease-out}@keyframes up{from{transform:translateY(100%)}}dialog::backdrop{background:#0f1f3399}
label{display:block;margin:9px 0;color:var(--mute);font-size:13px}
#toast{position:fixed;inset:calc(16px + env(safe-area-inset-top)) auto auto 50%;transform:translateX(-50%);width:max-content;max-width:calc(100vw - 32px);padding:10px 20px;border-radius:999px;background:linear-gradient(145deg,rgba(255,255,255,.34),rgba(255,255,255,.12));backdrop-filter:blur(26px) saturate(1.9);-webkit-backdrop-filter:blur(26px) saturate(1.9);border-top:1.5px solid rgba(255,255,255,.92);border-left:1px solid rgba(255,255,255,.70);border-right:1px solid rgba(255,255,255,.26);border-bottom:1px solid rgba(255,255,255,.20);box-shadow:inset 0 2px 3px rgba(255,255,255,.62),inset 0 -3px 8px rgba(6,52,84,.12),0 14px 36px rgba(6,52,84,.24);color:#07131f;font-size:13.5px;font-weight:800;letter-spacing:-.01em;text-align:center;z-index:99;animation:toastDrop .32s cubic-bezier(.34,1.4,.64,1)}
body.dark #toast{background:linear-gradient(145deg,rgba(255,255,255,.16),rgba(255,255,255,.05));border-top-color:rgba(255,255,255,.52);border-left-color:rgba(255,255,255,.32);border-right-color:rgba(255,255,255,.14);border-bottom-color:rgba(255,255,255,.08);color:#fff;box-shadow:inset 0 1.5px 2px rgba(255,255,255,.26),0 14px 38px rgba(0,0,0,.62)}
body[data-theme="velvet"] #toast{color:#fff;background:linear-gradient(145deg,rgba(255,255,255,.26),rgba(200,120,255,.16))}
body[data-theme="velvet"]:not(.dark) #toast{color:#220656}
@keyframes toastDrop{from{opacity:0;transform:translate(-50%,-18px) scale(.9)}to{opacity:1;transform:translate(-50%,0) scale(1)}}
#toast:not(:popover-open){display:none}
#rest{position:fixed;right:16px;bottom:calc(96px + env(safe-area-inset-bottom));z-index:6}
.welcome{text-align:center;padding-top:4vh}.welcome h1{font-size:38px}.welcome svg{width:100%;max-height:38vh;margin:14px 0}.welcome>.p{width:100%;min-height:58px}body:has(.welcome) nav{display:none}
body.dark{--ink:#f5f5f7;--mute:#a1a1aa;--soft:#18181b;--card:#0e0e10;--line:#27272a;background:#000000;color-scheme:dark}
body.dark .syncpill{background:#111113;border-color:#27272a;color:#f5f5f7}
body.dark .chip{background:#18181b;color:#f5f5f7;border-color:#27272a}
body:before{content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;background:
  linear-gradient(rgba(255,255,255,.26) 2px,transparent 2px) 0 0/100% 44px,
  linear-gradient(90deg,rgba(255,255,255,.26) 2px,transparent 2px) 50% 0/64px 100%;
  transform:perspective(360px) rotateX(60deg);transform-origin:bottom;
  -webkit-mask:linear-gradient(transparent 48%,#000 88%);mask:linear-gradient(transparent 48%,#000 88%);
  animation:bmAppFloor 3s linear infinite;opacity:.65}
@keyframes bmAppFloor{to{background-position:0 44px,50% 0}}
.g,.days button:not(.on),.tiles button:not(.p),.bento>*:not(.or):not(.bl):not(.gn),nav{background:rgba(255,255,255,.92);border:1.5px solid #fff;box-shadow:0 12px 30px rgba(6,52,84,.16)}
nav{border-radius:999px!important;padding:6px 8px!important}
nav .on{background:#07131f!important;color:#fff!important;border-radius:999px!important;box-shadow:0 6px 16px rgba(7,19,31,.24)}
.g,.bento>*,nav{backdrop-filter:blur(18px) saturate(1.4);-webkit-backdrop-filter:blur(18px) saturate(1.4)}
body.dark:before{opacity:0}body.dark .g,body.dark .days button:not(.on),body.dark .tiles button:not(.p),body.dark .bento>*:not(.or):not(.bl):not(.gn){background:#0e0e10;border-color:#27272a;box-shadow:none}body.dark nav{background:rgba(12,12,14,.94);border-color:#27272a;box-shadow:0 8px 28px rgba(0,0,0,.65)}body.dark nav .on{background:#fff!important;color:#000!important}body.dark .p,body.dark [data-a=start]{background:#fff;color:#000;border-color:#fff}body.dark .bento .or,body.dark .macros{background:#ff6a1a}body.dark .bento .bl{background:linear-gradient(165deg,#0a5b8c,#063454)}
dialog .g,.tiles button{backdrop-filter:none;-webkit-backdrop-filter:none}

/* =========================================================
   MEMBER THEME 2: LIQUID VELVET (True Liquid Glass — Light & Dark)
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
  --o:#8a35f5;--ink:#220656;--mute:#5a3b8c;--soft:rgba(255,255,255,.46);--card:rgba(255,255,255,.48);--line:rgba(255,255,255,.82);
  background:linear-gradient(135deg,#f5efff 0%,#e3d2ff 36%,#cfb2ff 72%,#ede2ff 100%) fixed;
  color:#220656;color-scheme:light;
}
body[data-theme="velvet"]:before,
body[data-theme="cyber"]:before{
  opacity:1;
  background:
    radial-gradient(circle at 18% 18%,rgba(196,105,255,.55),transparent 36%),
    radial-gradient(circle at 82% 20%,rgba(130,80,255,.46),transparent 38%),
    radial-gradient(circle at 72% 84%,rgba(232,121,249,.45),transparent 38%),
    radial-gradient(circle at 16% 82%,rgba(255,255,255,.88),transparent 36%);
  animation:bmVelvetDrift 13s ease-in-out infinite alternate;
}
body[data-theme="velvet"]:after,
body[data-theme="cyber"]:after{
  content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
  background-image:repeating-linear-gradient(
    90deg,
    rgba(255,255,255,.46) 0px,
    rgba(255,255,255,.06) 2px,
    rgba(98,38,200,.11) 5px,
    rgba(255,255,255,.14) 7px,
    transparent 10px
  );
  background-size:72px 100%;
  animation:bmRibsShimmer 24s linear infinite;
  opacity:.78;
}
/* --- DARK MODE (Exact Screenshot Royal Indigo Fluted Glass) --- */
body[data-theme="velvet"].dark,
body[data-theme="cyber"].dark{
  --o:#c86bff;--ink:#f8f4ff;--mute:rgba(235,222,255,.80);--soft:rgba(255,255,255,.12);--card:rgba(255,255,255,.13);--line:rgba(255,255,255,.28);
  background:linear-gradient(135deg,#210465 0%,#4611b2 42%,#6821e0 72%,#31088a 100%) fixed;
  color:#f8f4ff;color-scheme:dark;
}
body[data-theme="velvet"].dark:before,
body[data-theme="cyber"].dark:before{
  opacity:1;
  background:
    radial-gradient(circle at 22% 16%,rgba(220,126,255,.58),transparent 36%),
    radial-gradient(circle at 80% 24%,rgba(160,78,255,.50),transparent 38%),
    radial-gradient(circle at 68% 82%,rgba(238,140,255,.34),transparent 36%),
    radial-gradient(circle at 12% 84%,rgba(54,8,150,.75),transparent 42%);
}
body[data-theme="velvet"].dark:after,
body[data-theme="cyber"].dark:after{
  background-image:repeating-linear-gradient(
    90deg,
    rgba(255,255,255,.17) 0px,
    rgba(255,255,255,.02) 2px,
    rgba(18,2,58,.32) 5px,
    rgba(255,255,255,.04) 7px,
    transparent 10px
  );
  opacity:.95;
}
/* --- TRUE LIQUID GLASS CARDS (Specular Top/Left Rim + Heavy Refraction Blur) --- */
body[data-theme="velvet"] .g,
body[data-theme="velvet"] .days button:not(.on),
body[data-theme="velvet"] .tiles button:not(.p),
body[data-theme="velvet"] .bento>*:not(.or):not(.bl):not(.gn),
body[data-theme="velvet"] .pcard,
body[data-theme="cyber"] .g,
body[data-theme="cyber"] .days button:not(.on),
body[data-theme="cyber"] .tiles button:not(.p),
body[data-theme="cyber"] .bento>*:not(.or):not(.bl):not(.gn),
body[data-theme="cyber"] .pcard{
  background:linear-gradient(145deg,rgba(255,255,255,.58) 0%,rgba(255,255,255,.22) 52%,rgba(220,185,255,.32) 100%);
  border-top:1.5px solid rgba(255,255,255,.96);
  border-left:1.5px solid rgba(255,255,255,.82);
  border-right:1px solid rgba(255,255,255,.44);
  border-bottom:1px solid rgba(155,95,255,.22);
  border-radius:26px;
  box-shadow:
    inset 0 2px 2px rgba(255,255,255,.86),
    inset 0 22px 34px -20px rgba(255,255,255,.68),
    inset 0 -10px 22px -14px rgba(118,46,230,.18),
    0 16px 38px rgba(68,18,160,.16);
  backdrop-filter:blur(28px) saturate(1.9);
  -webkit-backdrop-filter:blur(28px) saturate(1.9);
}
body[data-theme="velvet"].dark .g,
body[data-theme="velvet"].dark .days button:not(.on),
body[data-theme="velvet"].dark .tiles button:not(.p),
body[data-theme="velvet"].dark .bento>*:not(.or):not(.bl):not(.gn),
body[data-theme="velvet"].dark .pcard,
body[data-theme="cyber"].dark .g,
body[data-theme="cyber"].dark .days button:not(.on),
body[data-theme="cyber"].dark .tiles button:not(.p),
body[data-theme="cyber"].dark .bento>*:not(.or):not(.bl):not(.gn),
body[data-theme="cyber"].dark .pcard{
  background:linear-gradient(145deg,rgba(255,255,255,.23) 0%,rgba(255,255,255,.07) 48%,rgba(198,118,255,.16) 100%);
  border-top:1.5px solid rgba(255,255,255,.60);
  border-left:1.5px solid rgba(255,255,255,.40);
  border-right:1px solid rgba(255,255,255,.16);
  border-bottom:1px solid rgba(255,255,255,.10);
  box-shadow:
    inset 0 2px 2px rgba(255,255,255,.48),
    inset 0 22px 34px -20px rgba(255,255,255,.26),
    inset 0 -12px 26px -14px rgba(32,4,90,.48),
    0 20px 44px rgba(16,2,54,.44);
}
body[data-theme="velvet"] .tiles button:not(.p),
body[data-theme="velvet"] .days button:not(.on),
body[data-theme="cyber"] .tiles button:not(.p),
body[data-theme="cyber"] .days button:not(.on){border-radius:16px}
body[data-theme="velvet"] input,
body[data-theme="velvet"] select,
body[data-theme="velvet"] textarea,
body[data-theme="cyber"] input,
body[data-theme="cyber"] select,
body[data-theme="cyber"] textarea{
  background:rgba(255,255,255,.48);
  border:1px solid rgba(255,255,255,.86);
  border-radius:14px;color:#220656;
  box-shadow:inset 0 1px 3px rgba(68,18,160,.10);
}
body[data-theme="velvet"].dark input,
body[data-theme="velvet"].dark select,
body[data-theme="velvet"].dark textarea,
body[data-theme="cyber"].dark input,
body[data-theme="cyber"].dark select,
body[data-theme="cyber"].dark textarea{
  background:rgba(255,255,255,.13);
  border:1px solid rgba(255,255,255,.26);
  color:#f8f4ff;
  box-shadow:inset 0 1px 3px rgba(18,2,58,.24);
}
body[data-theme="velvet"].dark input::placeholder,
body[data-theme="velvet"].dark textarea::placeholder{color:rgba(235,222,255,.60)}
body[data-theme="velvet"] select option{background:#f3eaff;color:#220656}
body[data-theme="velvet"].dark select option{background:#3b0ca3;color:#f8f4ff}
body[data-theme="velvet"] nav,
body[data-theme="cyber"] nav{
  background:linear-gradient(180deg,rgba(255,255,255,.62),rgba(236,220,255,.46));
  border-top:1.5px solid #fff;border-left:1px solid rgba(255,255,255,.85);
  border-right:1px solid rgba(255,255,255,.6);border-bottom:1px solid rgba(155,95,255,.22);
  border-radius:999px;
  box-shadow:inset 0 2px 2px rgba(255,255,255,.88),0 16px 36px rgba(68,18,160,.18);
  backdrop-filter:blur(30px) saturate(1.9);
  -webkit-backdrop-filter:blur(30px) saturate(1.9);
}
body[data-theme="velvet"].dark nav,
body[data-theme="cyber"].dark nav{
  background:linear-gradient(180deg,rgba(104,34,218,.58),rgba(48,10,126,.70));
  border:1px solid rgba(255,255,255,.32);
  box-shadow:inset 0 2px 2px rgba(255,255,255,.38),0 16px 38px rgba(16,2,54,.48);
}
body[data-theme="velvet"] nav .on,
body[data-theme="cyber"] nav .on{
  background:linear-gradient(180deg,#eba0ff 0%,#a44cf7 48%,#6b20d6 100%);
  color:#fff;border-radius:999px;
  box-shadow:inset 0 2px 3px rgba(255,255,255,.68),0 6px 20px rgba(162,72,255,.48);
}
body[data-theme="velvet"] .bento .or,
body[data-theme="velvet"] .macros,
body[data-theme="cyber"] .bento .or,
body[data-theme="cyber"] .macros{
  background:linear-gradient(180deg,#e492ff 0%,#a24af7 46%,#651cd3 100%);
  border-top:1.5px solid rgba(255,255,255,.78);
  border-left:1px solid rgba(255,255,255,.46);
  border-radius:26px;color:#fff;
  box-shadow:inset 0 3px 5px rgba(255,255,255,.65),inset 0 -4px 10px rgba(48,8,118,.42),0 16px 36px rgba(154,68,255,.42);
}
body[data-theme="velvet"] .bento .bl,
body[data-theme="cyber"] .bento .bl{
  background:linear-gradient(180deg,#8c9dff 0%,#5242f2 48%,#2f10a1 100%);
  border-top:1.5px solid rgba(255,255,255,.68);
  border-left:1px solid rgba(255,255,255,.40);
  border-radius:26px;color:#fff;
  box-shadow:inset 0 3px 5px rgba(255,255,255,.52),inset 0 -4px 10px rgba(28,10,110,.4),0 16px 34px rgba(68,46,216,.38);
}
body[data-theme="velvet"] .bento .gn,
body[data-theme="cyber"] .bento .gn{
  background:linear-gradient(180deg,#fff 0%,#e8ccff 48%,#be82ff 100%);
  color:#280860;border-top:1.5px solid #fff;border-left:1px solid rgba(255,255,255,.9);
  border-radius:26px;
  box-shadow:inset 0 3px 5px rgba(255,255,255,.92),0 14px 30px rgba(156,92,248,.30);
}
body[data-theme="velvet"] .ring,
body[data-theme="cyber"] .ring{
  background:conic-gradient(#fff calc(var(--v)*1%),rgba(255,255,255,.28) 0);
  box-shadow:0 0 24px rgba(255,255,255,.32);
}
body[data-theme="velvet"] .ring div,
body[data-theme="cyber"] .ring div{
  background:linear-gradient(160deg,rgba(255,255,255,.92),rgba(240,224,255,.88));
  color:#3b0ca3;border:1px solid #fff;
}
body[data-theme="velvet"].dark .ring div,
body[data-theme="cyber"].dark .ring div{
  background:linear-gradient(160deg,rgba(78,20,174,.90),rgba(44,8,118,.94));
  color:#f8f4ff;border:1px solid rgba(255,255,255,.32);
}
body[data-theme="velvet"] .p,
body[data-theme="velvet"] [data-a=start],
body[data-theme="velvet"] .pcard .pbtn,
body[data-theme="cyber"] .p,
body[data-theme="cyber"] [data-a=start],
body[data-theme="cyber"] .pcard .pbtn{
  background:linear-gradient(180deg,#eba0ff 0%,#a64df8 44%,#6c20d8 100%);
  border-top:1.5px solid rgba(255,255,255,.82);
  border-left:1px solid rgba(255,255,255,.48);
  border-right:1px solid rgba(255,255,255,.24);
  border-bottom:1px solid rgba(58,10,136,.42);
  border-radius:999px;color:#fff;
  box-shadow:inset 0 3px 5px rgba(255,255,255,.72),inset 0 -4px 8px rgba(48,8,118,.44),0 12px 28px rgba(162,72,255,.48);
}
body[data-theme="velvet"] .days .on,
body[data-theme="cyber"] .days .on{
  background:linear-gradient(180deg,#eba0ff,#8c3df5);color:#fff;
  border-top:1.5px solid rgba(255,255,255,.75);
  box-shadow:inset 0 2px 3px rgba(255,255,255,.65),0 6px 18px rgba(160,72,255,.42);
}
body[data-theme="velvet"] .chip,
body[data-theme="cyber"] .chip{
  background:rgba(255,255,255,.62);color:#4a12b2;border:1px solid rgba(255,255,255,.9);
  box-shadow:inset 0 1px 1px #fff;
}
body[data-theme="velvet"].dark .chip,
body[data-theme="cyber"].dark .chip{
  background:rgba(255,255,255,.15);color:#f8f4ff;border:1px solid rgba(255,255,255,.32);
  box-shadow:inset 0 1px 1px rgba(255,255,255,.32);
}
body[data-theme="velvet"] .chip.lime,
body[data-theme="cyber"] .chip.lime{background:#fff;color:#4c14b5;border-color:#fff}
body[data-theme="velvet"] .syncpill,
body[data-theme="cyber"] .syncpill{
  background:rgba(255,255,255,.62);border:1px solid #fff;color:#4a12b2;
}
body[data-theme="velvet"].dark .syncpill,
body[data-theme="cyber"].dark .syncpill{
  background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.34);color:#f8f4ff;
}
body[data-theme="velvet"] .bar i,
body[data-theme="cyber"] .bar i{background:linear-gradient(90deg,#c86bff,#7b2cf5)}
body[data-theme="velvet"].dark .bar i,
body[data-theme="cyber"].dark .bar i{background:linear-gradient(90deg,#e492ff,#fff)}
body[data-theme="velvet"] .pcard .pimg,
body[data-theme="velvet"] .ps-hero,
body[data-theme="cyber"] .pcard .pimg,
body[data-theme="cyber"] .ps-hero{
  background:rgba(255,255,255,.90);border-bottom-color:rgba(255,255,255,.65);
}
body[data-theme="velvet"] dialog,
body[data-theme="velvet"] #pSheet,
body[data-theme="velvet"] .ps-foot,
body[data-theme="cyber"] dialog,
body[data-theme="cyber"] #pSheet,
body[data-theme="cyber"] .ps-foot{
  background:linear-gradient(160deg,rgba(250,244,255,.92),rgba(232,216,255,.92));
  border-top:1.5px solid #fff;
  backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
}
body[data-theme="velvet"].dark dialog,
body[data-theme="velvet"].dark #pSheet,
body[data-theme="velvet"].dark .ps-foot,
body[data-theme="cyber"].dark dialog,
body[data-theme="cyber"].dark #pSheet,
body[data-theme="cyber"].dark .ps-foot{
  background:linear-gradient(160deg,rgba(98,32,212,.92),rgba(44,8,120,.95));
  border-top:1.5px solid rgba(255,255,255,.36);
}
body[data-theme="velvet"] .ai-banner,
body[data-theme="cyber"] .ai-banner{
  background:linear-gradient(135deg,#9f46f6,#5c19c8)!important;
  color:#fff!important;
  border-top:1.5px solid rgba(255,255,255,.68)!important;
  box-shadow:inset 0 2px 4px rgba(255,255,255,.45),0 14px 32px rgba(108,32,216,.34)!important;
}

/* =========================================================
   MEMBER THEME 3: SOLAR BRUTAL (Editorial Neo-Brutalist Pop)
   ========================================================= */
@keyframes bmSunFloat{
  0%{transform:translate3d(0,0,0) scale(1)}
  100%{transform:translate3d(3%,-2%,0) scale(1.07)}
}
body[data-theme="solar"]{
  --o:#ff5a1f;--ink:#161310;--mute:#5a5043;--soft:#ede2cf;--card:#fffaf0;--line:#161310;
  background:#f6eee0;color:#161310;color-scheme:light;
}
body[data-theme="solar"]:before{
  opacity:.95;
  background:
    radial-gradient(circle at 88% 12%,rgba(255,174,66,.46),transparent 36%),
    radial-gradient(circle at 6% 62%,rgba(255,90,31,.24),transparent 38%),
    radial-gradient(circle at 84% 88%,rgba(199,244,100,.42),transparent 34%);
  animation:bmSunFloat 11s ease-in-out infinite alternate;
}
body[data-theme="solar"]:after{
  content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;
  background-image:radial-gradient(rgba(22,19,16,.13) 1px,transparent 1px);
  background-size:16px 16px;
}
body[data-theme="solar"].dark{
  --ink:#fbf3e4;--mute:#c9bba4;--soft:#2a241d;--card:#1f1a15;--line:#f4a261;
  background:#14110e;color:#fbf3e4;color-scheme:dark;
}
body[data-theme="solar"].dark:after{background-image:radial-gradient(rgba(251,243,228,.09) 1px,transparent 1px)}
body[data-theme="solar"] h1{font-weight:900;letter-spacing:-.035em}
body[data-theme="solar"] .g,
body[data-theme="solar"] .days button:not(.on),
body[data-theme="solar"] .tiles button:not(.p),
body[data-theme="solar"] .bento>*:not(.or):not(.bl):not(.gn),
body[data-theme="solar"] .pcard{
  background:var(--card);
  border:2.5px solid var(--line);
  border-radius:16px;
  box-shadow:4px 4px 0 var(--line);
  backdrop-filter:none;-webkit-backdrop-filter:none;
}
body[data-theme="solar"] nav{
  background:var(--card);
  border:2.5px solid var(--line);
  border-radius:20px;
  box-shadow:4px 4px 0 var(--line);
  backdrop-filter:none;-webkit-backdrop-filter:none;
}
body[data-theme="solar"] nav .on{background:#ff5a1f;color:#fff;border:2px solid #161310;box-shadow:2px 2px 0 #161310;border-radius:13px}
body[data-theme="solar"] .bento .or,
body[data-theme="solar"] .macros{background:#ff5a1f;color:#fff;border:2.5px solid #161310;box-shadow:4px 4px 0 #161310}
body[data-theme="solar"] .bento .bl{background:#1b4dff;color:#fff;border:2.5px solid #161310;box-shadow:4px 4px 0 #161310}
body[data-theme="solar"] .bento .gn{background:#c7f464;color:#161310;border:2.5px solid #161310;box-shadow:4px 4px 0 #161310}
body[data-theme="solar"] .ring{border:2.5px solid #161310;background:conic-gradient(#161310 calc(var(--v)*1%),#ffffffaa 0)}
body[data-theme="solar"] .ring div{border:2px solid #161310;background:#fffaf0;color:#161310}
body[data-theme="solar"] button:active{transform:translate(2px,2px) scale(1)}
body[data-theme="solar"] .p,
body[data-theme="solar"] [data-a=start]{background:#ff5a1f;border:2px solid #161310;color:#fff;box-shadow:3px 3px 0 #161310;font-weight:800}
body[data-theme="solar"] .days .on{background:#161310;color:#c7f464;border:2px solid #161310;box-shadow:2px 2px 0 #ff5a1f}
body[data-theme="solar"] .chip{border:1.5px solid var(--line);box-shadow:2px 2px 0 var(--line);transform:rotate(-1deg);font-weight:800}
body[data-theme="solar"] .syncpill{background:#c7f464;border:1.5px solid #161310;color:#161310;box-shadow:2px 2px 0 #161310}
body[data-theme="solar"] .bar{border:1.5px solid var(--line)}
body[data-theme="solar"] .bar i{background:#ff5a1f}
body[data-theme="solar"] dialog,body[data-theme="solar"] #pSheet,body[data-theme="solar"] .ps-foot{background:var(--card);border-top:3px solid var(--line)}
body[data-theme="solar"] .ai-banner{background:#161310!important;color:#fffaf0!important;border:2.5px solid #161310!important;box-shadow:4px 4px 0 #ff5a1f!important}

/* Visual Theme Picker Cards */
.ts-card{display:flex;align-items:center;gap:12px;width:100%;text-align:left;padding:12px;border-radius:16px;border:2px solid var(--line);background:var(--soft);margin-bottom:9px;min-height:0}
.ts-card.on{border-color:var(--o);box-shadow:0 0 0 3px rgba(232,89,12,.18)}

/* Edge-docked floating Library Card — exact "Happy customers" widget style */
.lib-dock{position:fixed;right:0;bottom:calc(126px + env(safe-area-inset-bottom));z-index:4;width:74px;padding:0;border:0;background:transparent;cursor:pointer;min-height:0;overflow:visible;filter:drop-shadow(-4px 8px 18px rgba(6,52,84,.28));transition:transform .16s}
.lib-dock:active{transform:scale(.94)}
.lib-dock-card{width:74px;height:102px;border-radius:16px 0 0 16px;background:#fff;border:3px solid #fff;border-right:0;overflow:hidden;display:flex;align-items:center;justify-content:center}
body.dark .lib-dock-card{border-color:#27272a;background:#fff}
.lib-dock-card img{width:100%;height:100%;object-fit:contain;display:block;padding:2px}
.lib-dock-pill{position:absolute;bottom:-9px;right:4px;left:-8px;background:#0b0b0e;color:#fff;font-size:10px;font-weight:800;letter-spacing:.01em;padding:4px 8px;border-radius:999px;text-align:center;white-space:nowrap;box-shadow:0 4px 10px rgba(0,0,0,.32);border:1.5px solid #fff}
body.dark .lib-dock-pill{background:#fff;color:#000;border-color:#000}

/* Big Monumental Editorial Brand Footer (no nav links, inspired by THE JEALOUS ss) */
.bm-mega-footer{text-align:center;padding:34px 8px 18px;margin-top:8px;user-select:none}
.bm-mega-word{font-family:'Anybody',system-ui,sans-serif;font-weight:900;font-size:clamp(46px,15vw,76px);line-height:.88;letter-spacing:-.04em;text-transform:uppercase;color:#fff;text-shadow:0 4px 18px rgba(4,51,90,.28)}
body.dark .bm-mega-word{color:#fff;text-shadow:none}
body[data-theme="solar"]:not(.dark) .bm-mega-word{color:#161310;text-shadow:4px 4px 0 #ff5a1f}
body[data-theme="velvet"]:not(.dark) .bm-mega-word{color:#280860;text-shadow:0 4px 16px rgba(138,53,245,.20)}
.bm-mega-sub{margin-top:10px;font-size:10px;font-weight:800;letter-spacing:.26em;text-transform:uppercase;opacity:.78;color:#fff}
body.dark .bm-mega-sub{color:#a1a1aa}
body[data-theme="solar"]:not(.dark) .bm-mega-sub{color:#5a5043}
body[data-theme="velvet"]:not(.dark) .bm-mega-sub{color:#5a3b8c}
/* High-contrast plan card in Setup Wizard so text is sharp black on default blue theme */
.wiz-plan-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center;margin-bottom:12px}
.wiz-plan-box{background:#e7f6ff;border:1.5px solid rgba(7,19,31,.12);border-radius:18px;padding:12px 8px;color:#07131f!important}
.wiz-plan-box.active{background:#c6f432!important;border-color:#07131f!important;box-shadow:0 6px 16px rgba(154,205,22,.28)}
.wiz-plan-box b{display:block;font-size:19px;font-family:'Anybody',sans-serif;font-weight:900;color:#07131f!important;margin-top:2px}
.wiz-plan-box small{display:block;font-size:10.5px;font-weight:700;color:#456079!important}
.wiz-tier-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center;margin:8px 0 12px}
.wiz-meta-row{display:flex;justify-content:space-between;align-items:center;background:#e7f6ff;border:1.5px solid rgba(7,19,31,.10);border-radius:14px;padding:10px 12px;margin-top:8px;color:#07131f!important;font-size:13px}
body.dark .wiz-meta-row{background:#18181b;border-color:#27272a;color:#f5f5f7!important}
.wiz-meta-row b{font-family:'Anybody',sans-serif;font-weight:900;color:#07131f!important}
body.dark .wiz-meta-row b{color:#fff!important}
body.dark .wiz-plan-box{background:#18181b;border-color:#27272a;color:#f5f5f7!important}
body.dark .wiz-plan-box.active{background:#c6f432!important;color:#07131f!important}
body.dark .wiz-plan-box.active b,body.dark .wiz-plan-box.active small{color:#07131f!important}
body.dark .wiz-plan-box b{color:#fff!important}
body.dark .wiz-plan-box small{color:#a1a1aa!important}
/* Smooth 4-color swatch circles */
.sky-sw-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:12px 0}
.sky-sw-btn{height:58px!important;border-radius:18px!important;border:3px solid #fff!important;box-shadow:0 8px 20px rgba(6,52,84,.22)!important;color:#fff!important;font-size:11px!important;font-weight:900!important;display:flex!important;align-items:flex-end!important;justify-content:center!important;padding-bottom:6px!important}
.sky-sw-btn.on{outline:3px solid #07131f;transform:scale(1.06)}
body.dark .sky-sw-btn.on{outline-color:#fff}
/* Compact horizontal quick-tools pill bar on Home */
.qtools{display:flex;gap:8px;overflow-x:auto;padding:2px 0 6px;margin-bottom:8px}
.qtools::-webkit-scrollbar{display:none}
.qtools button{flex-shrink:0;min-height:38px;padding:7px 14px;border-radius:999px;font-size:12.5px;background:rgba(255,255,255,.92);border:1.5px solid #fff;box-shadow:0 6px 14px rgba(6,52,84,.10);display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
body.dark .qtools button{background:#121215;border-color:#27272a;color:#f5f5f7;box-shadow:none}

/* Admin Scheduled Meal Cards */
.meal-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:8px}
.mcard{background:var(--card);border:1px solid var(--line);border-radius:18px;overflow:hidden;cursor:pointer;display:flex;flex-direction:column;transition:transform .14s,border-color .14s}
.mcard:active{transform:scale(.97)}
.mcard:hover{border-color:var(--o)}
.mcard .mimg{height:118px;width:100%;background:#fff;display:flex;align-items:center;justify-content:center;padding:8px;overflow:hidden;border-bottom:1px solid var(--line);flex-shrink:0}
.mcard .mimg img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;display:block}
body.dark .mcard .mimg{background:#18181b}
.mcard .mb{padding:9px 10px}

/* Circular Macro Graph & Score Ring */
.donut-row{display:flex;align-items:center;justify-content:space-around;gap:12px;padding:12px;border-radius:18px;background:var(--soft);border:1px solid var(--line);margin:10px 0}
.donut-legend{display:grid;gap:5px;font-size:12px;flex:1}
.donut-legend div{display:flex;align-items:center;justify-content:space-between;gap:8px}
.dot-p{width:9px;height:9px;border-radius:99px;display:inline-block;margin-right:6px}
.dlg-handle{width:42px;height:4.5px;border-radius:99px;background:var(--line);margin:-8px auto 12px;cursor:grab}

/* Floating Eat button inside Meal Quick View */
.eat-fab{position:sticky;bottom:0;width:100%;min-height:50px;border-radius:999px;font-weight:800;font-size:15px;box-shadow:0 10px 26px rgba(232,89,12,.38);margin-top:12px}

/* Library Grid */
.lib-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}
/* 3-State Animated Day → Evening → Night Theme Cycle Toggle (1: Default Sky, 2: Solar Brutal, 3: Liquid Velvet) */
.bm-sky-toggle{position:relative!important;width:78px!important;height:32px!important;min-height:32px!important;border-radius:999px!important;padding:3px!important;border:1.5px solid rgba(255,255,255,.82)!important;cursor:pointer;display:inline-flex!important;align-items:center!important;overflow:hidden;flex-shrink:0;transition:background .45s ease,box-shadow .45s ease,border-color .45s ease;box-shadow:inset 0 1px 4px rgba(0,0,0,.18),0 6px 16px rgba(6,52,84,.18)!important}
.bm-sky-toggle[data-state="sky"]{background:linear-gradient(90deg,#38bdf8,#7dd3fc)!important}
.bm-sky-toggle[data-state="solar"]{background:linear-gradient(90deg,#ffb703,#ff5a1f)!important;border-color:#161310!important;box-shadow:2px 2px 0 #161310!important}
.bm-sky-toggle[data-state="velvet"]{background:linear-gradient(90deg,#2e1065,#7c3aed,#c084fc)!important;border-color:rgba(255,255,255,.55)!important;box-shadow:0 0 16px rgba(168,85,247,.45)!important}
.bm-sky-knob{position:relative;z-index:2;width:24px;height:24px;border-radius:999px;background:#fff;display:grid;place-items:center;font-size:13px;line-height:1;box-shadow:0 2px 8px rgba(0,0,0,.24);transition:transform .42s cubic-bezier(.34,1.45,.64,1),background .35s ease,box-shadow .35s ease}
.bm-sky-toggle[data-state="sky"] .bm-sky-knob{transform:translateX(0);background:#fff9db;box-shadow:0 0 10px #fde047,0 2px 6px rgba(0,0,0,.18)}
.bm-sky-toggle[data-state="solar"] .bm-sky-knob{transform:translateX(23px);background:#fff0d4;box-shadow:0 0 10px #fb923c,0 2px 6px rgba(0,0,0,.22)}
.bm-sky-toggle[data-state="velvet"] .bm-sky-knob{transform:translateX(46px);background:#1e0a4a;box-shadow:0 0 12px #e879f9,0 2px 6px rgba(0,0,0,.35)}
.bm-sky-track{position:absolute;inset:0;display:flex;align-items:center;justify-content:space-between;padding:0 7px;pointer-events:none;font-size:9px;opacity:.75;color:#fff}
.bm-sky-toggle[data-state="velvet"] .bm-sky-track{opacity:1}
/* Slide On/Off Light/Dark Toggle Capsule (matching Welcome page) */
.bm-switch{position:relative!important;width:58px!important;height:32px!important;min-height:32px!important;border-radius:999px!important;border:1.5px solid rgba(255,255,255,.72)!important;background:rgba(255,255,255,.30)!important;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);cursor:pointer;padding:3px!important;display:inline-flex!important;align-items:center!important;box-shadow:inset 0 1px 3px rgba(0,0,0,.15),0 6px 16px rgba(6,52,84,.16)!important;flex-shrink:0}
.bm-switch-knob{width:24px;height:24px;border-radius:999px;background:#fff;color:#0756b3;display:grid;place-items:center;font-size:13px;line-height:1;box-shadow:0 2px 8px rgba(0,0,0,.22);transform:translateX(0);transition:transform .28s cubic-bezier(.34,1.4,.64,1),background .25s,color .25s}
body.dark .bm-switch{background:rgba(255,255,255,.16)!important;border-color:rgba(255,255,255,.35)!important;box-shadow:none!important}
body.dark .bm-switch-knob{transform:translateX(26px);background:#18181b;color:#facc15}
.lib-card{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:10px;display:flex;flex-direction:column;gap:8px;min-width:0;cursor:pointer;transition:transform .14s,border-color .14s}
.lib-card:active{transform:scale(.97)}
.lib-card:hover{border-color:var(--o)}
.lib-card .lt{width:100%;height:110px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid var(--line)}
.lib-card .lt img{max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain}
.lib-pills{display:flex;gap:6px;overflow-x:auto;padding-bottom:4px;margin:8px 0}
.lib-pills::-webkit-scrollbar{display:none}
.lib-pills button{min-height:34px;padding:5px 12px;border-radius:999px;font-size:12px;white-space:nowrap;flex-shrink:0}
.lib-pills button{min-height:34px;padding:5px 12px;border-radius:999px;font-size:12px;white-space:nowrap;flex-shrink:0}
/* Ecosystem 10-Feature Arena Styles */
.eco-tabs{display:flex;gap:6px;overflow-x:auto;padding:2px 0 10px;margin-bottom:4px}
.eco-tabs::-webkit-scrollbar{display:none}
.eco-tabs button{min-height:36px;padding:6px 13px;font-size:12px;white-space:nowrap;flex-shrink:0;background:rgba(255,255,255,.92);border:1.5px solid #fff;box-shadow:0 6px 14px rgba(6,52,84,.12)}
body.dark .eco-tabs button:not(.p){background:#121215;border-color:#27272a;color:#f5f5f7;box-shadow:none}
.eco-pills{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0}
.eco-pills button{min-height:32px;padding:4px 11px;font-size:11.5px;border-radius:999px}
.eco-tip{display:inline-block;margin-top:4px;font-size:11px;font-weight:800;padding:3px 9px;border-radius:999px;background:#c6f432;color:#07131f}
.eco-swap-row{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:9px 11px;border-radius:16px;background:var(--soft);border:1px solid var(--line)}
.eco-chk-grid{display:flex;flex-wrap:wrap;gap:6px}
.eco-chk{min-height:30px!important;padding:4px 10px!important;font-size:11.5px!important;border-radius:999px!important;background:var(--soft);border:1px solid var(--line)}
.eco-chk.on{background:#dcfce7!important;color:#166534!important;border-color:#86efac!important;text-decoration:line-through}
.eco-chat{display:flex;flex-direction:column;gap:8px;max-height:320px;overflow-y:auto;padding:4px 0}
.eco-msg{padding:10px 13px;border-radius:18px;font-size:13.5px;line-height:1.45;max-width:88%}
.eco-msg.user{align-self:flex-end;background:#07131f;color:#fff;border-bottom-right-radius:6px}
.eco-msg.assistant{align-self:flex-start;background:var(--soft);color:var(--ink);border:1px solid var(--line);border-bottom-left-radius:6px}
body.dark .eco-msg.user{background:#fff;color:#000}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}body:before,body:after{animation:none!important}}
</style>
</head>
<body>
<script>try{const raw=localStorage.getItem('bm_theme')||'sky';const th=raw==='cyber'?'velvet':raw;document.body.dataset.theme=th;if(localStorage.getItem('bm_dark')==='1')document.body.classList.add('dark');}catch(e){}</script>
<main id="app">Loading…</main>
<nav id="nav"></nav>
<button id="ig-lib-fab" class="lib-dock" data-a="go" data-v="Library" aria-label="Open Exercise Library">
  <div class="lib-dock-card">
    <img src="/exercise-media/gifs/0319.gif" alt="Exercise Library">
  </div>
  <span class="lib-dock-pill">Library</span>
</button>
<button id="rest" class="p" data-a="stopRest" hidden></button>
<div id="toast" role="status" popover="manual"></div>
<dialog id="dlg"></dialog>
<dialog id="pSheet" aria-label="Product quick view and checkout"></dialog>
<form id="logout-form" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>
<script>
'use strict';
const BOOT = @json($bootstrap);
const CSRF = document.querySelector('meta[name=csrf-token]').content;
const STORES = 'profile foods foodEntries recipes workoutPlans workoutSessions exercises bodyMeasurements waterEntries cardioEntries sleepEntries progressPhotos settings'.split(' ');
const DB_NAME = 'bodymaxxing_' + BOOT.member.id;
const $ = s => document.querySelector(s), S = {};
let db, tab = 'Home', restEnd = 0, audio, syncTimer = null, syncState = BOOT.syncedAt ? 'Synced ✓' : 'Local';
let GYM = { member: BOOT.member, gym: BOOT.gym, checkedInToday: BOOT.checkedInToday, activeCount: BOOT.activeCount, socialFeed: BOOT.socialFeed || [], leaderboard: BOOT.leaderboard || [], monthLabel: BOOT.monthLabel, products: BOOT.products || [], orders: BOOT.orders || [], adminMeals: BOOT.adminMeals || [], scanQuota: BOOT.scanQuota || { used: 0, remaining: BOOT.member?.isSolo ? 0 : 3, limit: BOOT.member?.isSolo ? 0 : 3 }, nearbyGymsCount: BOOT.nearbyGymsCount || 0, exerciseLibrary: BOOT.exerciseLibrary || [], gymPlan: BOOT.gymPlan || [] };
let mealFilterMode = 'now';
let libTabQ = '', libTabMuscle = '', libTabDiff = '', libTabLimit = 36;
let nearbyGyms = null, nearbyBusy = false, nearbyGpsMsg = '', nearbyQ = '', nearbyLat = null, nearbyLng = null, nearbyHasGps = false;
const EX_ALIAS = {
  'bench press': 'barbell bench press',
  'overhead press': 'barbell seated overhead press',
  'incline dumbbell press': 'dumbbell incline bench press',
  'triceps pushdown': 'cable triceps pushdown (v-bar)',
  'lat pulldown': 'cable lat pulldown full range of motion',
  'barbell row': 'barbell bent over row',
  'seated row': 'cable seated row',
  'face pull': 'cable kneeling rear delt row (with rope) (male)',
  'biceps curl': 'dumbbell biceps curl',
  'squat': 'barbell full squat',
  'romanian deadlift': 'barbell romanian deadlift',
  'leg press': 'sled 45° leg press (side pov)',
  'calf raise': 'lever standing calf raise',
  'skull crusher': 'barbell lying triceps extension skull crusher',
  'hammer curl': 'dumbbell hammer curl',
  'overhead extension': 'dumbbell standing triceps extension',
  'dumbbell bench press': 'dumbbell bench press',
  'lateral raise': 'dumbbell lateral raise',
  'deadlift': 'barbell deadlift',
  'lunge': 'walking lunge',
  'leg curl': 'lever lying leg curl',
  'leg extension': 'lever leg extension',
  'chest fly': 'cable middle fly',
  'dips': 'chest dip',
  'rear delt fly': 'dumbbell rear fly',
  'shrug': 'barbell shrug',
  'plank': 'weighted front plank',
  'crunch': 'crunch floor',
  'hanging leg raise': 'hanging leg hip raise',
  'goblet squat': 'dumbbell goblet squat',
  'glute bridge': 'low glute bridge on floor',
  'hip thrust': 'barbell glute bridge two legs on bench (male)',
  'dumbbell shoulder press': 'dumbbell seated shoulder press',
  'dumbbell row': 'dumbbell one arm bent-over row',
  'back extension': 'lever back extension',
  'step-up': 'dumbbell step-up',
  'bulgarian split squat': 'barbell single leg split squat',
  'bench dip': 'three bench dip',
  'side plank': 'bodyweight incline side plank',
  'machine chest press': 'lever chest press',
  'pull-up': 'pull-up',
  'push-up': 'push-up',
  'barbell curl': 'barbell curl',
  'russian twist': 'russian twist',
  'dead bug': 'dead bug',
};
const findEx = name => {
  const lib = GYM.exerciseLibrary || [];
  if (!lib.length) return undefined;
  const raw = String(name || '').trim().toLowerCase();
  if (!raw) return undefined;
  let hit = lib.find(e => e.name.toLowerCase() === raw);
  if (hit) return hit;
  const alias = EX_ALIAS[raw];
  if (alias) {
    hit = lib.find(e => e.name.toLowerCase() === alias);
    if (hit) return hit;
  }
  const tokens = raw.replace(/[^a-z0-9 ]/g, '').split(/\s+/).filter(w => w.length > 2);
  if (!tokens.length) return undefined;
  let best = null, bestScore = 0;
  for (const e of lib) {
    const en = e.name.toLowerCase();
    let score = 0;
    for (const t of tokens) if (en.includes(t)) score += 2;
    if (score > 0 && score >= tokens.length) {
      if (en.includes(raw)) score += 3;
      score -= Math.abs(en.length - raw.length) * 0.02;
      if (score > bestScore) { bestScore = score; best = e; }
    }
  }
  return best || undefined;
};

const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const uid = () => Date.now().toString(36) + Math.random().toString(36).slice(2, 6);
const day = (d = new Date()) => [d.getFullYear(), d.getMonth() + 1, d.getDate()].map(n => String(n).padStart(2, '0')).join('-');
const sum = (a, f) => a.reduce((t, x) => t + f(x), 0), R = Math.round;
let tt; const toast = m => { const t = $('#toast'); t.textContent = m; t.hidePopover?.(); t.showPopover?.(); clearTimeout(tt); tt = setTimeout(() => t.hidePopover?.(), 2600); };
const done = t => new Promise((ok, no) => { t.oncomplete = ok; t.onerror = t.onabort = () => no(t.error); });

function scheduleCloudSync() {
  syncState = 'Syncing…';
  clearTimeout(syncTimer);
  syncTimer = setTimeout(() => pushCloudSync(true), 1200);
}
async function pushCloudSync(silent = false) {
  try {
    const res = await fetch('/member/tracker/sync', {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: JSON.stringify({ data: S })
    });
    if (!res.ok) throw new Error('Sync failed');
    syncState = 'Synced ✓';
    const el = $('#sync-pill'); if (el) el.textContent = '☁ ' + syncState;
    if (!silent) toast('Cloud backup synced ✓');
  } catch {
    syncState = 'Offline';
    const el = $('#sync-pill'); if (el) el.textContent = '● ' + syncState;
    if (!silent) toast('Saved locally (offline)');
  }
}

async function put(s, o) {
  const t = db.transaction(s, 'readwrite');
  t.objectStore(s).put(o);
  await done(t);
  const i = S[s].findIndex(x => x.id === o.id);
  i < 0 ? S[s].push(o) : S[s][i] = o;
  scheduleCloudSync();
}
async function del(s, id) {
  const t = db.transaction(s, 'readwrite');
  t.objectStore(s).delete(id);
  await done(t);
  S[s] = S[s].filter(x => x.id !== id);
  scheduleCloudSync();
}
async function load() {
  for (const s of STORES) {
    S[s] = await new Promise((ok, no) => {
      const r = db.transaction(s).objectStore(s).getAll();
      r.onsuccess = () => ok(r.result);
      r.onerror = () => no(r.error);
    });
  }
  const hasLocal = S.settings.length || S.foodEntries.length || S.workoutSessions.length;
  if (!hasLocal && BOOT.tracker && typeof BOOT.tracker === 'object') {
    const t = db.transaction(STORES, 'readwrite'), ok = done(t);
    STORES.forEach(s => {
      if (Array.isArray(BOOT.tracker[s])) {
        const os = t.objectStore(s);
        BOOT.tracker[s].forEach(x => { if (x && typeof x.id === 'string') os.put(x); });
      }
    });
    await ok;
    for (const s of STORES) {
      S[s] = await new Promise((ok, no) => {
        const r = db.transaction(s).objectStore(s).getAll();
        r.onsuccess = () => ok(r.result);
        r.onerror = () => no(r.error);
      });
    }
    syncState = 'Synced ✓';
  }
  // Auto-activate default 7-day Home Workout split for free solo users
  if (GYM.member.isSolo && (!S.workoutPlans || !S.workoutPlans.length) && Array.isArray(GYM.gymPlan) && GYM.gymPlan.length) {
    const t = db.transaction(['workoutPlans'], 'readwrite'), ok = done(t);
    const os = t.objectStore('workoutPlans');
    for (const gp of GYM.gymPlan) {
      os.put({
        id: 'd' + gp.dayOfWeek,
        name: gp.dayTitle,
        ex: (gp.exercises || []).map(e => ({ name: e.name, sets: +e.sets || 3, reps: +e.reps || 12, rest: +e.rest || 60, essential: !!e.essential }))
      });
    }
    await ok;
    S.workoutPlans = await new Promise((ok2, no2) => {
      const r = db.transaction('workoutPlans').objectStore('workoutPlans').getAll();
      r.onsuccess = () => ok2(r.result);
      r.onerror = () => no2(r.error);
    });
  }
}

const cfg = () => S.settings.find(x => x.id === 'main') || { id: 'main', kcal: 2200, protein: 130, carbs: 250, fat: 70, water: 3000, weekly: 5 };
const FOODS = `Egg, whole boiled,155,13,1.1,11,50
Egg white,52,11,.7,.2,33
Roti, wheat,297,9,55,4,40
Paratha, plain,320,7,45,13,70
Rice, cooked,130,2.7,28,.3
Brown rice, cooked,123,2.7,26,1
Toor dal, cooked,116,7,18,2
Rajma, cooked,127,9,23,.5
Chole, cooked,164,9,27,2.6
Paneer,296,18,4,23
Chicken breast, cooked,165,31,0,3.6
Fish, rohu cooked,140,20,0,6
Milk, toned,60,3.2,4.7,3
Curd,61,3.5,4.7,3.3
Banana,89,1.1,23,.3,110
Apple,52,.3,14,.2,180
Oats, dry,389,17,66,7
Idli,135,4,28,.4,40
Dosa, plain,168,4,29,4,90
Poha, cooked,130,2.5,23,3
Upma,140,3.5,20,5
Soya chunks, dry,345,52,33,.5
Whey powder,400,78,8,6,30
Mixed vegetables, cooked,80,2.5,10,3.5
Potato, boiled,87,2,20,.1
Peanuts,567,26,16,49
Almonds,579,21,22,50,1.2
Ghee,900,0,0,100`.split('\n').map((l, i) => {
  const a = l.split(','); let k = a.findIndex((x, j) => j && !isNaN(x));
  const v = a.slice(k).map(Number);
  return { id: 'b' + i, name: a.slice(0, k).join(','), kcal: v[0], p: v[1], c: v[2], f: v[3], piece: v[4] || 0 };
});
'Sambar,65,3,9,2|Khichdi,120,4,20,3|Veg biryani,160,4,25,5|Chicken biryani,190,10,22,7|Aloo paratha,230,5,32,9,90|Puri,350,7,44,16,25|Besan chilla,190,10,22,7,60|Egg bhurji,170,11,3,13|Palak paneer,140,7,6,10|Bhindi sabzi,100,2,9,6|Sprouts,100,7,17,.5|Sattu,400,22,62,6|Chaas buttermilk,35,2,4,1|Lassi sweet,95,3,14,3|Chai with milk and sugar,60,1.5,9,2|Mutton cooked,260,26,0,17|Tofu,120,13,3,7|Makhana,350,10,77,.5|Bread slice,265,9,49,3,30|Peanut butter,590,25,20,50|Sweet potato boiled,86,1.6,20,.1|Papaya,43,.5,11,.3|Mango,60,.8,15,.4|Orange,47,.9,12,.1,130|Samosa,310,5,32,18,60|Vada,290,9,30,15,50'.split('|').forEach((l, i) => {
  const [name, kcal, p, c, f, piece = 0] = l.split(',');
  FOODS.push({ id: 'in' + i, name, kcal: +kcal, p: +p, c: +c, f: +f, piece: +piece });
});
const allFoods = () => [...S.foods, ...FOODS];
const PLAN = [['Rest',''],['Push','Barbell Bench Press,Barbell Seated Overhead Press,Dumbbell Incline Bench Press,Cable Triceps Pushdown (V-Bar)'],['Pull','Cable Lat Pulldown Full Range Of Motion,Barbell Bent Over Row,Cable Kneeling Rear Delt Row (With Rope) (Male),Dumbbell Biceps Curl'],['Legs','Barbell Full Squat,Barbell Romanian Deadlift,Sled 45° Leg Press (Side Pov),Lever Standing Calf Raise'],['Arms','Barbell Curl,Barbell Lying Triceps Extension Skull Crusher,Dumbbell Hammer Curl,Dumbbell Standing Triceps Extension'],['Upper Body','Dumbbell Bench Press,Cable Seated Row,Dumbbell Lateral Raise,Pull-Up'],['Lower Body','Barbell Deadlift,Walking Lunge,Lever Lying Leg Curl,Lever Leg Extension']];
const plan = d => S.workoutPlans.find(x => x.id === 'd' + d) || { id: 'd' + d, name: PLAN[d][0], ex: PLAN[d][1] ? PLAN[d][1].split(',').map(name => ({ name, sets: 3, reps: 10, rest: 90 })) : [] };
const active = () => S.workoutSessions.find(x => !x.end);
const finished = () => S.workoutSessions.filter(x => x.end).sort((a, b) => b.start - a.start);
const volume = w => sum(w.ex, e => sum(e.sets.filter(s => s.done), s => s.kg * s.reps));
const history = n => finished().flatMap(w => w.ex.filter(e => e.name === n)).map(e => e.sets.filter(s => s.done)).filter(a => a.length);
const e1rm = s => s.reps == 1 ? s.kg : s.reps <= 12 ? s.kg * (1 + s.reps / 30) : 0;
function records(n) { const a = history(n).flat(); return a.length ? `Best ${Math.max(...a.map(s => s.kg))} kg, ${Math.max(...a.map(s => s.reps))} reps, est. 1RM ${R(Math.max(...a.map(e1rm)))} kg` : 'No record yet'; }
function streak() { const wk = t => { const d = new Date(t); d.setDate(d.getDate() - (d.getDay() + 6) % 7); return day(d); }; const c = {}; finished().forEach(w => c[wk(w.start)] = (c[wk(w.start)] || 0) + 1); const d = new Date(); let n = 0; if ((c[wk(d)] || 0) >= cfg().weekly) n++; for (;;) { d.setDate(d.getDate() - 7); if ((c[wk(d)] || 0) < cfg().weekly) return n; n++; } }
const totals = date => { const e = S.foodEntries.filter(x => x.date === date); return { e, kcal: sum(e, x => x.kcal), p: sum(e, x => x.p), c: sum(e, x => x.c), f: sum(e, x => x.f) }; };
const card = (h, b) => `<section class="g">${h ? `<h2>${h}</h2>` : ''}${b}</section>`;
const btn = (a, t, extra = '', cls = '') => `<button class="${cls}" data-a="${a}" ${extra}>${t}</button>`;
const bar = (n, v, max, u = 'g') => `<div class="row"><span>${n}</span><small>${R(v)} / ${max} ${u}</small></div><div class="bar"><i style="width:${Math.min(100, v / max * 100)}%"></i></div>`;
const weights = () => S.bodyMeasurements.filter(x => x.kg).sort((a, b) => a.date.localeCompare(b.date));
const waterToday = () => sum(S.waterEntries.filter(x => x.date === day()), x => x.ml);
const water = () => card('Water', bar('Today', waterToday(), cfg().water, 'ml') + `<div class="row">${btn('water','+250 ml','data-v="250"')}${btn('water','+500 ml','data-v="500"')}${btn('customWater','Custom')}${btn('undoWater','Undo')}</div>`);
const back = n => { const d = new Date(); d.setDate(d.getDate() - n); return d; };
const macros = t => `<div class="g macros"><div>Protein<b>${R(t.p)} g</b></div><div>Fat<b>${R(t.f)} g</b></div><div>Carbs<b>${R(t.c)} g</b></div></div>`;
const get = (id, def) => S.settings.find(x => x.id === id) || { id, ...def };
const isDark = () => get('theme', { dark: false }).dark;
const MEALS = ['Breakfast', 'Lunch', 'Snacks', 'Dinner'];
const food = n => allFoods().find(f => f.name.startsWith(n));
const DIETS = { Veg: ['Oats:50,Milk:250,Banana:110','Rice:200,Toor dal:200,Curd:100,Mixed veg:150','Peanuts:30,Apple:180','Roti:120,Paneer:100,Mixed veg:150'], Egg: ['Egg, whole:150,Bread:60,Milk:250','Rice:200,Toor dal:200,Curd:100','Banana:110,Peanuts:30','Roti:120,Egg bhurji:150,Mixed veg:150'], 'Non-veg': ['Egg, whole:150,Bread:60','Rice:200,Chicken breast:150,Curd:100','Banana:110,Milk:250','Roti:120,Chicken breast:120,Mixed veg:150'] };
const diet = () => get('diet', { meals: {} });
const logItem = (x, meal) => { const f = allFoods().find(f => f.id === x.foodId); if (!f) return; const k = x.g / 100; return put('foodEntries', { id: uid(), date: day(), meal, foodId: f.id, name: f.name, g: x.g, kcal: f.kcal * k, p: f.p * k, c: f.c * k, f: f.f * k }); };
const SPLITS = { 'Push Pull Legs': ['Rest','Push','Pull','Legs','Push','Pull','Legs'], 'Bro Split': ['Rest','Chest','Back','Shoulders','Legs','Arms','Core'], 'Upper Lower': ['Rest','Upper','Lower','Rest','Upper','Lower','Rest'], 'Full Body 3 Day': ['Rest','Full','Rest','Full','Rest','Full','Rest'], 'Home, No Gym': ['Rest','Home','Rest','Home','Rest','Home','Rest'] };
const DAYSET = { Push: 'Barbell Bench Press,Barbell Seated Overhead Press,Dumbbell Incline Bench Press,Dumbbell Lateral Raise,Cable Triceps Pushdown (V-Bar)', Pull: 'Cable Lat Pulldown Full Range Of Motion,Barbell Bent Over Row,Cable Seated Row,Cable Kneeling Rear Delt Row (With Rope) (Male),Dumbbell Biceps Curl', Legs: 'Barbell Full Squat,Barbell Romanian Deadlift,Sled 45° Leg Press (Side Pov),Lever Lying Leg Curl,Lever Standing Calf Raise', Chest: 'Barbell Bench Press,Dumbbell Incline Bench Press,Cable Middle Fly,Chest Dip', Back: 'Barbell Deadlift,Cable Lat Pulldown Full Range Of Motion,Barbell Bent Over Row,Cable Seated Row', Shoulders: 'Barbell Seated Overhead Press,Dumbbell Lateral Raise,Dumbbell Rear Fly,Barbell Shrug', Arms: 'Barbell Curl,Barbell Lying Triceps Extension Skull Crusher,Dumbbell Hammer Curl,Dumbbell Standing Triceps Extension', Core: 'Weighted Front Plank,Crunch Floor,Hanging Leg Hip Raise,Russian Twist', Upper: 'Barbell Bench Press,Barbell Bent Over Row,Barbell Seated Overhead Press,Cable Lat Pulldown Full Range Of Motion,Dumbbell Biceps Curl', Lower: 'Barbell Full Squat,Barbell Romanian Deadlift,Walking Lunge,Lever Lying Leg Curl,Lever Standing Calf Raise', Full: 'Barbell Full Squat,Barbell Bench Press,Barbell Bent Over Row,Barbell Seated Overhead Press,Weighted Front Plank', Home: 'Push-Up,Dumbbell Goblet Squat,Walking Lunge,Low Glute Bridge On Floor,Weighted Front Plank', Rest: '' };
const ICONS = [[/egg/i,'🥚'],[/roti|paratha|dosa/i,'🫓'],[/rice|upma|poha/i,'🍚'],[/dal|rajma|chole|soya/i,'🍲'],[/paneer/i,'🧀'],[/chicken/i,'🍗'],[/fish/i,'🐟'],[/milk|curd|whey/i,'🥛'],[/banana/i,'🍌'],[/apple/i,'🍎'],[/oats|idli/i,'🥣'],[/veg/i,'🥗'],[/potato/i,'🥔'],[/peanut|almond/i,'🥜'],[/ghee/i,'🧈']];
const pic = (id, name) => { const i = S.settings.find(x => x.id === 'img:' + id); return `<span class="pic">${i ? `<img src="${esc(i.img)}" alt="">` : (ICONS.find(x => x[0].test(name)) || [0, '🍽️'])[1]}</span>`; };
const portion = f => f.piece ? f.piece * (/egg|roti|idli/i.test(f.name) ? 2 : 1) : /milk/i.test(f.name) ? 250 : /rice|dal|rajma|chole|curd|poha|upma|chicken|fish|veg/i.test(f.name) ? 150 : /oats|soya/i.test(f.name) ? 40 : /peanut/i.test(f.name) ? 30 : /ghee/i.test(f.name) ? 5 : 100;
const mealNow = () => { const h = new Date().getHours(); return h < 11 ? 'Breakfast' : h < 16 ? 'Lunch' : h < 19 ? 'Snacks' : 'Dinner'; };
let lastAdd = [], showAll = false, W = null, step = 0, hiit = 0, swStart = 0, qrScanner = null;
const stopHiit = () => { clearInterval(hiit); hiit = 0; };

function chart(v) {
  if (v.length < 2) return '<small>Add at least two entries to see a chart.</small>';
  const lo = Math.min(...v), hi = Math.max(...v), r = hi - lo || 1;
  const p = v.map((y, i) => [i * 292 / (v.length - 1) + 4, 86 - (y - lo) / r * 74]);
  const d = p.map(([x, y], i) => i ? `C${(p[i - 1][0] + x) / 2},${p[i - 1][1]} ${(p[i - 1][0] + x) / 2},${y} ${x},${y}` : `M${x},${y}`).join('');
  return `<svg viewBox="0 0 300 100" width="100%"><path d="${d}L296,100L4,100Z" fill="#1f6bff1f"/><path d="${d}" fill="none" stroke="#1f6bff" stroke-width="3"/></svg><div class="row"><small>Low ${lo}</small><small>High ${hi}</small></div>`;
}

const CUES = { 'Bench press':'Shoulder blades back, feet planted, bar to mid-chest.','Overhead press':'Brace abs and glutes, press straight up.','Incline dumbbell press':'Low incline, lower slowly.','Triceps pushdown':'Elbows pinned to your sides.','Lat pulldown':'Chest up, pull elbows down.','Barbell row':'Flat back, pull to lower ribs.','Face pull':'Pull to forehead, elbows high.','Biceps curl':'No swinging.','Squat':'Brace, knees follow toes, controlled depth.','Romanian deadlift':'Hips back, bar close, flat back.','Leg press':'Do not lock knees hard.','Calf raise':'Pause at top and bottom.','Deadlift':'Brace, push floor away, never round back.','Lunge':'Long step, front foot flat.','Pull-up':'Full hang to chin over bar.' };
const target = n => [0,1,2,3,4,5,6].flatMap(d => plan(d).ex).find(e => e.name === n) || { reps: 10, sets: 3 };
function advise(name) {
  const h = history(name), T = target(name), r = T.reps;
  if (!h.length) return { t: `First time: choose a weight for ${r} reps with 2 to spare.` };
  const top = a => { const w = Math.max(...a.map(s => s.kg)); return [w, Math.min(...a.filter(s => s.kg === w).map(s => s.reps))]; };
  const [w, min] = top(h[0]), prev = h[1] && top(h[1]);
  let kg = w, reps = min < r ? r : min + 1, why = 'Same weight, build reps.';
  if (w && min >= r + 2 && h[0].length >= T.sets) { kg = w + (/squat|deadlift|leg press/i.test(name) ? 5 : 2.5); reps = r; why = 'You beat target on every set.'; }
  else if (w && min < r - 2 && prev && prev[0] === w && prev[1] < r - 2) { kg = Math.round(w * .9 / 2.5) * 2.5; reps = r; why = 'Ease off ~10% after two tough sessions.'; }
  return { kg, reps, t: `Try ${kg ? kg + ' kg × ' : ''}${reps} reps. ${why}` };
}
function coach() {
  const a = active(), ex = a ? a.ex : plan(new Date().getDay()).ex, t = totals(day()), g = cfg(), left = R(g.protein - t.p);
  return card('Coach for today', (ex.length ? '<small>Warm up first. Pain? Stop.</small>' + ex.map((e, i) => {
    const x = advise(e.name);
    return `<div class="row"><span><b>${esc(e.name)}</b><br><small>${x.t}<br>${CUES[e.name] || ''}</small></span>${a && x.reps ? btn('apply', 'Apply', `data-i="${i}"`) : ''}</div>`;
  }).join('') : '<p>Rest day. Walk, stretch and sleep well.</p>') + `<p class="m">${left > 0 ? `${left} g protein left. Good options: paneer, chicken, eggs, soya, curd.` : 'Protein target reached.'}${waterToday() < g.water ? ` ${g.water - waterToday()} ml water left.` : ''}</p>`);
}

function quick() {
  const n = {}; S.foodEntries.forEach(e => n[e.foodId] = (n[e.foodId] || 0) + 1);
  const list = allFoods().sort((a, b) => (n[b.id] || 0) - (n[a.id] || 0));
  return card('Tap to eat: ' + mealNow(), `<div class="tiles">${S.recipes.map(m => `<button data-a="eatMeal" data-v="${m.id}">${pic(m.items[0].foodId, m.items[0].name)}<b>${esc(m.name)}</b><br><small>${R(sum(m.items, x => x.kcal))} kcal</small></button>`).join('')}${(showAll ? list : list.slice(0, 9)).map(f => { const g = portion(f); return `<button data-a="eat" data-v="${f.id}">${pic(f.id, f.name)}<b>${esc(f.name)}</b><br><small>${g}g · ${R(f.kcal * g / 100)} kcal<br>${R(f.p * g / 100)}g P</small></button>`; }).join('')}</div><div class="row">${btn('more', showAll ? 'Show less' : 'All foods')}${btn('photo', 'Food photo')}${lastAdd.length ? btn('undoEat', 'Undo') : ''}</div>`);
}
function plate() {
  const t = totals(day()); if (!t.e.length) return '';
  return card('Today’s plate', ['Breakfast','Lunch','Snacks','Dinner'].map(m => {
    const e = t.e.filter(x => x.meal === m);
    return e.length ? bar(m, sum(e, x => x.kcal), cfg().kcal, 'kcal') + `<div class="tiles">${e.map(x => `<button data-a="editFood" data-v="${x.id}">${pic(x.foodId, x.name)}<small>${esc(x.name)}<br>${R(x.kcal)} kcal</small></button>`).join('')}</div>` + btn('saveMeal', 'Save as one-tap meal', `data-v="${m}"`) : '';
  }).join(''));
}

const LIB = { Chest:'Bench press,Incline bench press,Decline bench press,Dumbbell bench press,Incline dumbbell press,Chest fly,Cable crossover,Pec deck,Push-up,Dips,Machine chest press',Back:'Deadlift,Pull-up,Chin-up,Lat pulldown,Barbell row,Dumbbell row,Seated row,T-bar row,Straight-arm pulldown,Back extension,Rack pull',Shoulders:'Overhead press,Dumbbell shoulder press,Arnold press,Lateral raise,Front raise,Rear delt fly,Face pull,Upright row,Shrug',Biceps:'Biceps curl,Barbell curl,Hammer curl,Preacher curl,Incline curl,Concentration curl,Cable curl',Triceps:'Triceps pushdown,Skull crusher,Overhead extension,Close-grip bench press,Triceps kickback,Bench dip',Legs:'Squat,Front squat,Goblet squat,Hack squat,Leg press,Lunge,Bulgarian split squat,Step-up,Leg extension,Leg curl,Romanian deadlift,Hip thrust,Glute bridge,Calf raise,Seated calf raise',Core:'Plank,Side plank,Crunch,Cable crunch,Hanging leg raise,Russian twist,Ab wheel,Dead bug,Mountain climber' };
const TOOLS = [['numbers','🧮','My Numbers'],['diet','🍱','My Diet'],['splits','🔁','Splits'],['lib','📚','Library'],['cardio','🏃','Cardio'],['measure','📏','Body'],['supps','💊','Supplements'],['stopwatch','⏱️','Stopwatch'],['orm','💪','1RM'],['photos','📸','Photos'],['badges','🏆','Badges'],['accent','🎨','Colour']];

const ART = '<svg viewBox="0 0 300 240" aria-hidden="true"><circle cx="70" cy="60" r="48" fill="#7dd3fc"/><circle cx="220" cy="130" r="86" fill="#cfe9ff"/><path d="M0 235q30-90 70 0zM225 235q40-110 75 0z" fill="#93c5fd"/><g stroke-linecap="round" stroke-linejoin="round" fill="none"><path d="M125 222l5-50 22-22 22 22 6 50" stroke="#1f6bff" stroke-width="18"/><path d="M152 150V102" stroke="#0b5cad" stroke-width="30"/><path d="M148 108l-38-8V58M158 108l38-8V58" stroke="#f2a67c" stroke-width="12"/><path d="M62 56h182" stroke="#171a21" stroke-width="7"/><path d="M68 34v44M82 40v32M238 34v44M224 40v32" stroke="#171a21" stroke-width="11"/><circle cx="153" cy="78" r="17" fill="#f2a67c"/></g></svg>';
const DEF = { name: BOOT.member.name, age:'', h:'', w:'', sex:'Male', goal:'Build muscle', level:'Beginner', days:'4', gear:'Gym', food:'Veg', pain:'None' };
const chips = (k, a) => `<div class="tiles">${a.map(v => btn('wpick', v, `data-k="${k}" data-v="${v}"`, W[k] === v ? 'p' : '')).join('')}</div>`;
const field = (k, l, t = 'number') => `<label>${l}<input data-w="${k}" type="${t}" value="${esc(W[k])}" maxlength="30"></label>`;
const WEEK = { 3:'Rest,Full,Rest,Full,Rest,Full,Rest', 4:'Rest,Upper,Lower,Rest,Upper,Lower,Rest', 5:'Rest,Push,Pull,Legs,Rest,Upper,Lower', 6:'Rest,Push,Pull,Legs,Push,Pull,Legs' };
const swap = s => Object.fromEntries(s.split(',').map(x => x.split('>')));
const GEAR = { Dumbbells: swap('Bench press>Dumbbell bench press,Overhead press>Dumbbell shoulder press,Triceps pushdown>Overhead extension,Lat pulldown>Dumbbell row,Barbell row>Dumbbell row,Seated row>Dumbbell row,Face pull>Rear delt fly,Squat>Goblet squat,Leg press>Bulgarian split squat,Leg curl>Glute bridge,Deadlift>Romanian deadlift'), 'No equipment': swap('Bench press>Push-up,Overhead press>Push-up,Incline dumbbell press>Push-up,Dumbbell bench press>Push-up,Lateral raise>Plank,Triceps pushdown>Bench dip,Lat pulldown>Back extension,Barbell row>Back extension,Seated row>Back extension,Face pull>Dead bug,Biceps curl>Side plank,Squat>Step-up,Romanian deadlift>Glute bridge,Leg press>Lunge,Leg curl>Glute bridge,Calf raise>Calf raise,Deadlift>Glute bridge') };
const PAIN = { Knee: swap('Squat>Glute bridge,Goblet squat>Glute bridge,Lunge>Glute bridge,Step-up>Glute bridge,Leg press>Hip thrust,Bulgarian split squat>Hip thrust'), 'Lower back': swap('Deadlift>Hip thrust,Romanian deadlift>Glute bridge,Barbell row>Seated row,Squat>Leg press,Back extension>Dead bug'), Shoulder: swap('Overhead press>Face pull,Dumbbell shoulder press>Face pull,Bench press>Machine chest press,Dips>Triceps pushdown,Bench dip>Dead bug') };
function nums(u) {
  const w = +u.w, h = +u.h, age = +u.age, male = u.sex === 'Male';
  const days = +u.days || 4;
  // Exact Mifflin-St Jeor BMR (matches Calculator.net & Google AI Overview)
  const bmr = 10 * w + 6.25 * h - 5 * age + (male ? 5 : -161);
  // Activity multipliers synced directly to workout days/week
  const daysMult = days >= 6 ? 1.725 : (days >= 4 ? 1.55 : (days >= 2 ? 1.375 : 1.2));
  const act = u.act || (days >= 6 ? 'High' : (days >= 4 ? 'Medium' : 'Low'));
  const mult = act === 'High' ? Math.max(1.725, daysMult) : (act === 'Low' ? 1.2 : Math.max(1.55, daysMult));
  const maintain = R(bmr * mult);
  const minSafe = male ? 1500 : 1200;
  const fatLoss = Math.max(minSafe, maintain - 450);
  const bulk = maintain + 300;
  const kcal = u.goal === 'Lose fat' ? fatLoss : (u.goal === 'Build muscle' ? bulk : (u.goal === 'Get stronger' ? maintain + 150 : maintain));
  // Protein strictly 1.5x to 2.0x per kg body weight
  const pMin = R(w * 1.5);
  const pMax = R(w * 2.0);
  const perKg = u.goal === 'Lose fat' ? 2.0 : (u.goal === 'Stay fit' ? 1.5 : 1.8);
  const protein = R(w * perKg);
  const fat = R(kcal * 0.25 / 9);
  const carbs = Math.max(0, R((kcal - protein * 4 - fat * 9) / 4));
  // Water minimum ALWAYS 3.0 L/day!
  const water = Math.min(5000, Math.max(3000, R((w * 38 + (days >= 5 ? 600 : 300)) / 100) * 100));
  const how = `BMR ${R(bmr)} × ${mult} (${days} days/wk)`;
  return { teen: age < 18, act, how, extra: kcal - maintain, bmr: R(bmr), keep: maintain, maintain, fatLoss, bulk, kcal, protein, pMin, pMax, perKg, fat, water, carbs, bmi: (w / (h / 100) ** 2).toFixed(1) };
}
const me = () => { const u = S.settings.find(x => x.id === 'user'); return u && { ...u, w: weights().pop()?.kg || u.w }; };
const targets = () => { const n = nums(W); return { id: 'main', kcal: n.kcal, protein: n.protein, fat: n.fat, carbs: n.carbs, water: n.water, weekly: +W.days }; };
async function makePlan() { const names = WEEK[W.days].split(','), reps = { 'Build muscle':10,'Lose fat':12,'Get stronger':6,'Stay fit':12 }[W.goal], sets = W.level === 'Advanced' ? 4 : 3; for (let i = 0; i < 7; i++) { const list = DAYSET[names[i]] ? DAYSET[names[i]].split(',') : []; const ex = [...new Set(list.map(n => { n = GEAR[W.gear]?.[n] || n; return PAIN[W.pain]?.[n] || n; }))].slice(0, W.level === 'Beginner' ? 4 : 6); await put('workoutPlans', { id: 'd' + i, name: names[i], ex: ex.map(name => ({ name, sets, reps, rest: W.goal === 'Get stronger' ? 150 : 75 })) }); } }
const buildDiet = k => { const meals = {}; DIETS[k].forEach((s, i) => meals[MEALS[i]] = s.split(/,(?=[A-Z])/).map(x => { const [n, g] = x.split(':'); return { foodId: food(n)?.id, g: +g }; }).filter(x => x.foodId)); return put('settings', { id: 'diet', meals }); };
function wizard() {
  const n = step === 3 ? nums(W) : 0;
  const pages = [
    ['About you', field('name','Name','text') + field('age','Age (13+)') + chips('sex',['Male','Female'])],
    ['Your body', field('h','Height (cm)') + field('w','Weight (kg)')],
    ['Your goal', chips('goal',['Build muscle','Lose fat','Get stronger','Stay fit']) + '<label>Experience</label>' + chips('level',['Beginner','Intermediate','Advanced']) + '<label>Days per week</label>' + chips('days',['3','4','5','6'])],
    ['Your plan', n && `<div class="wiz-tier-grid"><div class="wiz-plan-box ${W.goal==='Lose fat'?'active':''}"><small>Fat Loss</small><b>${n.fatLoss}</b><small>kcal/day</small></div><div class="wiz-plan-box ${W.goal==='Stay fit'?'active':''}"><small>Maintain</small><b>${n.maintain}</b><small>kcal/day</small></div><div class="wiz-plan-box ${W.goal==='Build muscle'||W.goal==='Get stronger'?'active':''}"><small>Bulk</small><b>${n.bulk}</b><small>kcal/day</small></div></div><div class="wiz-meta-row"><span>Your Goal (${W.goal})</span><b>${n.kcal} kcal</b></div><div class="wiz-meta-row"><span>Protein (${n.pMin}–${n.pMax} g)</span><b>${n.protein} g (${n.perKg}×/kg)</b></div><div class="wiz-meta-row"><span>Daily Water (min 3 L)</span><b>${(n.water / 1000).toFixed(1)} L</b></div><p style="color:#456079;font-size:11.5px;margin-top:8px;text-align:center">${n.how} · BMI ${n.bmi}</p>`]
  ];
  return `<div class="welcome" style="text-align:left;padding-top:3vh"><div class="bar"><i style="width:${(step + 1) * 25}%"></i></div><h1>${pages[step][0]}</h1><div class="g">${pages[step][1]}</div><div class="row">${btn('wback','Back')}${btn('wskip','Skip')}${btn('wnext', step === 3 ? 'Start 💪' : 'Next', '', 'p')}</div></div>`;
}

const TUNES = { Chime:[523,659,784,1047], Bell:[880,660,880,660], Beep:[1000,0,1000,0,1000] };
const rem = () => get('rem', { on:false, tune:'Chime', every:90, from:'08:00', to:'22:00', list:[['Breakfast','08:30'],['Lunch','13:30'],['Snacks','17:00'],['Dinner','20:30']] });
function play(n) { audio = audio || new AudioContext(); audio.resume(); TUNES[n].forEach((hz, i) => { if (!hz) return; const o = audio.createOscillator(), v = audio.createGain(), t = audio.currentTime + i * .22; o.frequency.value = hz; v.gain.setValueAtTime(.4, t); v.gain.exponentialRampToValueAtTime(.001, t + .35); o.connect(v).connect(audio.destination); o.start(t); o.stop(t + .36); }); }
const mins = s => +s.slice(0, 2) * 60 + +s.slice(3);
function alerts() { const r = rem(), a = r.list.map(([n, t]) => [n + ' time 🍽️', mins(t)]); if (r.every) for (let m = mins(r.from); m <= mins(r.to); m += r.every) a.push(['Drink water 💧', m]); return a; }
let fired = ''; setInterval(() => { if (!db || !S.settings || !rem().on) return; const n = new Date(), m = n.getHours() * 60 + n.getMinutes(), key = day() + m; if (fired === key) return; const hit = alerts().filter(x => x[1] === m); if (!hit.length) return; fired = key; const text = hit.map(x => x[0]).join(', '); play(rem().tune); navigator.vibrate?.([300,100,300]); toast(text); }, 5000);

const quickBar = `<div class="tiles">${TOOLS.slice(0, 4).map(([a, i, l]) => `<button data-a="${a}"><span class="pic">${i}</span>${l}</button>`).join('')}</div>`;
const V = {
  Home() {
    if (W) return wizard();
    if (!S.settings.some(x => x.id === 'seen')) {
      return `<div class="welcome">Welcome to<h1>BodyMaxxing</h1><p class="m">${esc(GYM.gym?.gymName || 'Member Arena')} · Cloud Synced</p>${ART}${btn('begin','Start  ›››','','p')}</div>`;
    }
    const t = totals(day()), g = cfg(), p = plan(new Date().getDay()), a = active(), sl = S.sleepEntries.find(x => x.date === day()), cm = sum(S.cardioEntries.filter(x => x.date === day()), x => x.min), w = weights().pop();
    const tile = (act, label, val, cls = '', extra = '') => `<button class="${cls}" data-a="${act}" ${extra}><small>${label}</small><b>${val}</b></button>`;
    const displayName = esc(get('user', { name: GYM.member.name }).name);
    const isSolo = !!GYM.member.isSolo;
    const gymBanner = isSolo
      ? `<div class="g" style="padding:12px 14px"><div class="row" style="margin:0"><div><span class="chip ok">Home Mode</span> <span class="chip lime">🔥 ${GYM.member.streakCurrent}d</span><br><small>Free Plan · Home Workout Active</small></div>${btn('quickCheckin', GYM.checkedInToday ? 'Done ✓' : 'Check In', '', GYM.checkedInToday ? '' : 'p')}</div></div>`
      : `<div class="g" style="padding:12px 14px"><div class="row" style="margin:0"><div><span class="chip ${GYM.member.isActive ? 'ok' : 'bad'}">${GYM.member.isActive ? 'Gym Active' : 'Expired'}</span> <span class="chip lime">🔥 ${GYM.member.streakCurrent}d</span><br><small>${esc(GYM.gym?.gymName || '')} · ${GYM.activeCount} training now</small></div>${btn('quickCheckin', GYM.checkedInToday ? 'Checked In ✓' : 'Check In', '', GYM.checkedInToday ? '' : 'p')}</div></div>`;
    const aiBanner = isSolo
      ? `<button data-a="go" data-v="JoinGym" class="g ai-banner" style="width:100%;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#334155,#0f172a);color:#fff;border:1.5px solid rgba(255,255,255,.35);padding:14px 16px;margin-bottom:12px"><span style="text-align:left"><b style="display:block;font-size:15.5px;font-family:'Anybody',sans-serif">🔒 AI Food Scanner</b><small style="color:#cbd5e1">0 scans on Free Plan · Join a gym for 3/day</small></span><span class="chip lime">JOIN GYM</span></button>`
      : `<button data-a="scanFood" class="g ai-banner" style="width:100%;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#0a5b8c,#063454);color:#fff;border:1.5px solid rgba(255,255,255,.45);padding:14px 16px;margin-bottom:12px"><span style="text-align:left"><b style="display:block;font-size:15.5px;font-family:'Anybody',sans-serif">📸 AI Food Scanner</b><small style="color:#cfe9ff">${GYM.scanQuota?.remaining ?? 3}/3 left today · resets 12 AM</small></span><span class="chip lime">SCAN</span></button>`;
    const thNow = curThemeStyle();
    const thIcon = thNow === 'solar' ? '🌅' : (thNow === 'velvet' ? '🌙' : '☀️');
    return `<div class="head"><h1 style="margin:0;font-size:28px;line-height:1.1">Hi ${displayName}!</h1><div style="display:flex;gap:8px;align-items:center"><button type="button" class="bm-sky-toggle" data-state="${thNow}" data-a="cycleTheme" aria-label="Switch theme (Day, Evening, Night)"><span class="bm-sky-track"><span>·</span><span>·</span><span>✦</span></span><span class="bm-sky-knob">${thIcon}</span></button><button type="button" class="bm-switch" data-a="theme" role="switch" aria-checked="${isDark() ? 'true' : 'false'}" aria-label="Toggle dark mode"><span class="bm-switch-knob">${isDark() ? '🌙' : '☀️'}</span></button></div></div><div style="height:12px"></div>` +
      gymBanner +
      `<div class="days">${[6,5,4,3,2,1,0].map(n => { const d = back(n); return btn('dayview', `${d.toLocaleDateString('en',{weekday:'short'})}<b>${d.getDate()}</b>`, `data-v="${day(d)}"`, n ? '' : 'on'); }).join('')}</div>` +
      aiBanner +
      `<div class="bento">
        <button class="or tall" data-a="addFood"><small>Calories</small><div class="ring" style="--v:${Math.min(100, t.kcal / g.kcal * 100)}"><div><b>${R(Math.abs(g.kcal - t.kcal))}</b><small>${t.kcal > g.kcal ? 'over' : 'left'}</small></div></div><small>${R(t.kcal)} / ${g.kcal} kcal</small></button>
        <button class="bl tall" data-a="water" data-v="250"><small>Water</small><b>${(waterToday() / 1000).toFixed(2)} L</b><div class="glass"><i style="height:${Math.min(100, waterToday() / g.water * 100)}%"></i></div><small>Tap +250 ml</small></button>
      </div>` +
      macros(t) +
      `<div class="bento">
        ${tile('go', a ? 'Resume Workout' : 'Today’s Workout', esc(a?.name || p.name), 'gn wide', 'data-v="Workout"')}
        ${tile('sleep', 'Sleep', sl ? (sl.min / 60).toFixed(1) + ' h' : 'Add')}
        ${tile('weight', 'Weight', w ? w.kg + ' kg' : 'Add')}
        ${tile('cardio', 'Cardio', cm + ' min')}
        ${isSolo ? tile('go', 'Nearby Gyms', (GYM.nearbyGymsCount || 0) + ' listed', '', 'data-v="JoinGym"') : tile('go', 'Gym Arena', GYM.activeCount + ' live', '', 'data-v="Gym"')}
      </div>` +
      `<div class="bento" style="margin-bottom:12px">
        <button data-a="ecoOpen" data-v="leagues"><small>League · ❄️ ${GYM.member.streakFreezes ?? 1}</small><b>${esc(GYM.member.leagueTier || 'Bronze')}</b><small>${GYM.member.weeklyXp ?? 0} XP this wk</small></button>
        <button data-a="ecoOpen" data-v="health"><small>Daily Steps</small><b>${(GYM.member.stepsToday ?? 0).toLocaleString()}</b><small>/ 10,000 goal</small></button>
        <button data-a="ecoOpen" data-v="coach"><small>Auto-Pilot</small><b>🤖 AI Coach</b><small>Diet &amp; overload</small></button>
        <button data-a="ecoOpen" data-v="wars"><small>City Battles</small><b>⚔️ Wars</b><small>Gym vs Gym</small></button>
        <button data-a="ecoOpen" data-v="feed"><small>Viral Card</small><b>📸 Feed</b><small>Story maker</small></button>
        <button data-a="ecoOpen" data-v="trainers"><small>1:1 &amp; Form</small><b>🏅 Coaches</b><small>Verified pros</small></button>
      </div>` +
      card('Tools', `<div class="tiles">${TOOLS.map(([x, i, l]) => `<button data-a="${x}"><span class="pic">${i}</span>${l}</button>`).join('')}</div>`) +
      `<footer class="bm-mega-footer" aria-label="${esc(GYM.gym?.gymName || 'BodyMaxxing')}">
        <div class="bm-mega-word" style="word-break:break-word">${esc(isSolo ? 'BODYMAXXING' : (GYM.gym?.gymName || 'BodyMaxxing'))}</div>
        <div class="bm-mega-sub">${isSolo ? 'FREE HOME WORKOUT ARENA' : 'POWERED BY BODYMAXXING'}</div>
      </footer>`;
  },
  Nutrition() {
    const t = totals(day());
    const isSolo = !!GYM.member.isSolo;
    const remScans = GYM.scanQuota?.remaining ?? (isSolo ? 0 : 3);
    const allAdmin = GYM.adminMeals || [];
    const liveAdmin = allAdmin.filter(m => m.isVisibleNow);
    const shownMeals = mealFilterMode === 'all' ? allAdmin : liveAdmin;
    const adminMealsCard = allAdmin.length ? card('Curated Meals', `<div class="row" style="margin:0 0 8px"><small>${mealFilterMode === 'all' ? 'All scheduled meals' : 'Available right now'}</small><div style="display:flex;gap:6px">${btn('mealMode', `Now (${liveAdmin.length})`, 'data-v="now" style="min-height:30px;padding:4px 10px;font-size:11px"', mealFilterMode === 'now' ? 'p' : '')}${btn('mealMode', `All (${allAdmin.length})`, 'data-v="all" style="min-height:30px;padding:4px 10px;font-size:11px"', mealFilterMode === 'all' ? 'p' : '')}</div></div>` + (shownMeals.length ? `<div class="meal-grid">${shownMeals.map(m => `<div role="button" tabindex="0" class="mcard" data-a="openMeal" data-v="${esc(m.id)}"><div class="mimg">${m.imageUrl ? `<img src="${esc(m.imageUrl)}" alt="${esc(m.name)}">` : `<span style="font-size:32px">🍱</span>`}</div><div class="mb"><small style="color:var(--o);font-weight:700;font-size:10px;text-transform:uppercase">${esc(m.category)}</small><b style="display:block;font-size:13.5px;line-height:1.25;margin:1px 0">${esc(m.name)}</b><small style="font-weight:700;color:var(--ink)">${R(m.calories)} kcal</small></div></div>`).join('')}</div>` : '<small>No meals scheduled for this time slot. Tap "All" to browse.</small>')) : '';

    const scanBtn = isSolo
      ? btn('go', '🔒 AI Scan (0/day · Gym Only)', 'data-v="JoinGym" style="flex:1"')
      : btn('scanFood', `📸 Scan Food (${remScans}/3 left)`, 'style="flex:1"', 'p');
    return card('', `<div class="row" style="margin:0">${scanBtn}${btn('diet', '🍱 My Diet')}</div>`) +
      (window.bmRenderSmartDiet ? window.bmRenderSmartDiet() : '') +
      adminMealsCard +
      quick() + plate() +
      card('', btn('addFood', 'Add food', 'style="width:100%"', 'p') + `<div class="row">${btn('custom', 'New custom food')}<small>${R(t.kcal)} kcal today</small></div>`) +
      ['Breakfast','Lunch','Dinner','Snacks'].map(m => card(m, t.e.filter(x => x.meal === m).map(x => `<div class="row"><span>${esc(x.name)}<br><small>${x.g} g, ${R(x.kcal)} kcal, P ${R(x.p)} C ${R(x.c)} F ${R(x.f)}</small></span>${btn('editFood', 'Edit', `data-v="${x.id}"`)}</div>`).join('') || '<small>Nothing logged.</small>')).join('') +
      card('Last 7 days', [...Array(7)].map((_, i) => { const d = back(i), n = totals(day(d)); return `<div class="row"><small>${day(d)}</small><span>${R(n.kcal)} kcal, ${R(n.p)} g protein</span></div>`; }).join('')) +
      '<small>Built-in nutrition values are estimates.</small>';
  },
  Workout() {
    const a = active();
    if (a) {
      return card(esc(a.name), `<div class="row">${btn('finish','Finish','','p')}${btn('discard','Discard')}</div>`) + a.ex.map((e, i) => {
        const prev = history(e.name)[0];
        const info = findEx(e.name);
        return card(`<span role="button" tabindex="0" data-a="demoEx" data-n="${esc(e.name)}" style="display:flex;justify-content:space-between;align-items:center;gap:10px;cursor:pointer"><span style="display:flex;align-items:center;gap:10px;min-width:0">${window.renderBmThumb ? window.renderBmThumb(info || { name: e.name }) : ''}<span style="overflow:hidden;text-overflow:ellipsis">${esc(e.name)}</span></span>${btn('demoEx', 'Info', `data-n="${esc(e.name)}" onclick="event.stopPropagation()" style="min-height:32px;padding:4px 12px;font-size:12px;flex-shrink:0"`, 'p')}</span>`, `<small>Last: ${prev ? prev.map(s => s.kg + '×' + s.reps).join(', ') : 'none'}<br>${records(e.name)}</small>${window.bmOverloadTip ? window.bmOverloadTip(e.name, history) : ''}` + e.sets.map((s, j) => `<div class="row"><label>kg<input type="number" inputmode="decimal" min="0" value="${s.kg}" data-f="kg" data-i="${i}" data-j="${j}"></label><label>reps<input type="number" inputmode="numeric" min="0" value="${s.reps}" data-f="reps" data-i="${i}" data-j="${j}"></label>${btn('tick', s.done ? '✓' : 'Done', `data-i="${i}" data-j="${j}"`, s.done ? 'p' : '')}${btn('delSet', '×', `data-i="${i}" data-j="${j}"`)}</div>`).join('') + btn('addSet', 'Add set', `data-i="${i}"`));
      }).join('');
    }
    const todayGym = (GYM.gymPlan || []).find(gp => gp.dayOfWeek === new Date().getDay());
    const gymBanner = GYM.member.isSolo
      ? card('🏠 Home Workout Active', `<p class="m" style="margin-bottom:8px">Your free 7-day bodyweight split is active.${todayGym ? ` Today: <b>${esc(todayGym.dayTitle)}</b>` : ''}</p><div class="row">${btn('applyGymPlan', 'Reset Home Split', 'style="flex:1"')}${btn('go', '📍 Join Gym', 'data-v="JoinGym" style="flex:1"', 'p')}</div>`)
      : ((GYM.gymPlan || []).length ? card('⭐ ' + esc(GYM.gym?.gymName || 'Gym') + ' Essential Plan', `<p class="m" style="margin-bottom:8px">Split: <b>${esc(GYM.gymPlan[0]?.splitName || 'Custom')}</b>${todayGym ? ` · Today: <b>${esc(todayGym.dayTitle)}</b> (${todayGym.exercises.length} exercises)` : ''}</p><div class="row">${btn('applyGymPlan', 'Use Gym Coach Plan', 'style="flex:1"', 'p')}${btn('go', 'Library', 'data-v="Library"')}</div>`) : '');
    return gymBanner + card('', `<div class="row">${btn('splits','🔁 Split','','p')}${btn('ecoOpen','🤖 AI Coach','data-v="coach"')}${btn('go','📚 Library','data-v="Library"')}</div>`) +
      PLAN.map((_, i) => (new Date().getDay() + i) % 7).map(d => {
        const p = plan(d);
        return card(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'][d] + ': ' + esc(p.name), p.ex.map((e, i) => {
          const info = findEx(e.name);
          return `<div class="row" style="flex-wrap:nowrap"><div role="button" tabindex="0" data-a="demoEx" data-n="${esc(e.name)}" style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;cursor:pointer">${window.renderBmThumb ? window.renderBmThumb(info || { name: e.name }) : ''}<span style="flex:1;min-width:0">${e.essential ? '⭐ ' : ''}<b>${esc(e.name)}</b><br><small>${e.sets} × ${e.reps}, rest ${e.rest}s${e.notes ? ' · ' + esc(e.notes) : ''}</small></span></div><span style="display:flex;flex-direction:column;gap:4px;flex-shrink:0">${btn('demoEx', 'Info', `data-n="${esc(e.name)}" style="min-height:30px;padding:3px 12px;font-size:11px"`, 'p')}${btn('editEx', 'Edit', `data-d="${d}" data-i="${i}" style="min-height:28px;padding:2px 9px;font-size:11px"`)}</span></div>`;
        }).join('') + `<div class="row">${p.ex.length ? btn('start', 'Start', `data-d="${d}"`, 'p') : ''}${btn('editEx', 'Add exercise', `data-d="${d}" data-i="-1"`)}${btn('renameDay', 'Rename', `data-d="${d}"`)}</div>`);
      }).join('');
  },
  Library() {
    const src = (GYM.exerciseLibrary && GYM.exerciseLibrary.length) ? GYM.exerciseLibrary : [];
    const groups = [...new Set(src.map(e => e.muscleGroup))];
    const ql = libTabQ.toLowerCase();
    const list = src.filter(e =>
      (!libTabMuscle || e.muscleGroup === libTabMuscle) &&
      (!libTabDiff || e.difficulty === libTabDiff) &&
      (!ql || e.name.toLowerCase().includes(ql) || (e.equipment || '').toLowerCase().includes(ql) || (e.muscleGroup || '').toLowerCase().includes(ql))
    );
    const slice = list.slice(0, libTabLimit);
    return card('', `<div class="row" style="margin:0 0 8px">${btn('go','← Home','data-v="Home" style="min-height:36px;padding:6px 12px;font-size:12px"')}<small><b>${list.length.toLocaleString()}</b> exercises</small></div><input id="libt-q" value="${esc(libTabQ)}" placeholder="Search exercises, muscle, equipment…" style="margin-bottom:6px"><select id="libt-d" style="min-height:40px;font-size:13px"><option value="">All levels</option><option ${libTabDiff==='Beginner'?'selected':''}>Beginner</option><option ${libTabDiff==='Intermediate'?'selected':''}>Intermediate</option><option ${libTabDiff==='Advanced'?'selected':''}>Advanced</option></select><div class="lib-pills"><button type="button" data-a="libTabMg" data-v="" class="${!libTabMuscle ? 'p' : ''}">All</button>${groups.map(g => `<button type="button" data-a="libTabMg" data-v="${esc(g)}" class="${libTabMuscle === g ? 'p' : ''}">${esc(g)}</button>`).join('')}</div>`) +
      `<div class="lib-grid">${slice.map(ex => `<div class="lib-card" role="button" tabindex="0" data-a="demoEx" data-n="${esc(ex.name)}"><div class="lt">${ex.thumbUrl || ex.gifUrl ? `<img src="${esc(ex.thumbUrl || ex.gifUrl)}" loading="lazy" alt="${esc(ex.name)}">` : `<span style="font-size:28px">💪</span>`}</div><b style="font-size:12.5px;line-height:1.25;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">${esc(ex.name)}</b><small style="font-size:10.5px">${esc(ex.muscleGroup)}</small><div style="display:flex;gap:6px;margin-top:auto">${btn('demoEx','Info',`data-n="${esc(ex.name)}" onclick="event.stopPropagation()" style="flex:1;min-height:34px;padding:4px 8px;font-size:11px"`)}${btn('pick','+ Add',`data-v="${esc(ex.name)}" onclick="event.stopPropagation()" style="flex:1;min-height:34px;padding:4px 8px;font-size:11px"`,'p')}</div></div>`).join('') || '<div class="g" style="grid-column:1/-1;text-align:center"><small>No exercises found.</small></div>'}</div>` +
      (list.length > libTabLimit ? `<div class="row" style="justify-content:center;margin-top:12px">${btn('libTabMore', `Load More (${(list.length - libTabLimit).toLocaleString()} left)`, 'style="width:100%"')}</div>` : '');
  },
  JoinGym() {
    const list = nearbyGyms;
    const cards = nearbyBusy
      ? '<div class="g" style="text-align:center;padding:24px"><b>Searching nearby gyms…</b></div>'
      : (list && list.length
        ? list.map(g => {
            const waText = encodeURIComponent(`Hi ${g.ownerName || g.gymName}! I found ${g.gymName} on BodyMaxxing. My name is ${GYM.member.name} (${GYM.member.email || ''}). I want to join your gym!`);
            const mapsUrl = (g.latitude != null && g.longitude != null)
              ? `https://www.google.com/maps/dir/?api=1&destination=${g.latitude},${g.longitude}`
              : `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent([g.gymName, g.address, g.city, g.pincode].filter(Boolean).join(', '))}`;
            return `<div class="g" style="padding:15px">
              <div class="row" style="margin:0 0 6px;align-items:flex-start">
                <div style="flex:1;min-width:0">
                  <b style="font-size:17px;font-family:'Anybody',sans-serif;display:block">${esc(g.gymName)}</b>
                  <small>${esc([g.address, g.city, g.pincode].filter(Boolean).join(', ') || 'Location shared on inquiry')}</small>
                </div>
                ${g.distanceKm != null ? `<span class="chip lime" style="flex-shrink:0">${g.distanceKm} km</span>` : (g.city ? `<span class="chip" style="flex-shrink:0">${esc(g.city)}</span>` : '')}
              </div>
              <div class="row" style="justify-content:flex-start;gap:6px;margin:8px 0">
                <span class="chip ok">${g.memberCount || 0} members</span>
                ${g.monthlyFee ? `<span class="chip">₹${R(g.monthlyFee)}/mo</span>` : ''}
                ${g.onlineDiscountFlat > 0 ? `<span class="chip lime">₹${R(g.onlineDiscountFlat)} Store Offer</span>` : ''}
              </div>
              <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap">
                ${g.dayPassEnabled !== false ? `<button type="button" data-a="ecoBuyPass" data-id="${esc(g.id)}" data-name="${esc(g.gymName)}" data-price="${g.dayPassPrice || 99}" style="flex:1;min-height:42px;background:#c6f432;color:#07131f;border:0;font-size:13px">🎟 Day Pass ₹${g.dayPassPrice || 99}</button>` : ''}
                ${g.waPhone ? `<a href="https://wa.me/${g.waPhone}?text=${waText}" target="_blank" rel="noopener" class="p" style="flex:1;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;min-height:42px;font-size:13px;font-weight:800">Join WhatsApp</a>` : ''}
                <a href="${mapsUrl}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;min-height:42px;padding:0 14px;background:var(--soft);border:1.5px solid var(--line);color:var(--ink);font-size:13px;font-weight:800">📍 Map</a>
                ${g.mobile ? `<a href="tel:${esc(g.mobile)}" style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;min-height:42px;padding:0 14px;background:var(--soft);border:1.5px solid var(--line);color:var(--ink);font-size:13px;font-weight:800">📞</a>` : ''}
              </div>
            </div>`;
          }).join('')
        : '<div class="g" style="text-align:center;padding:22px"><small>No partner gyms match your search yet. Try clearing the search or check back soon!</small></div>');

    return card('Find a Gym Near You', `<p class="m" style="margin-bottom:10px">Join a BodyMaxxing partner gym to unlock <b>3 daily AI Food Scans</b>, <b>Gym Store pickup</b>, <b>QR Check-In</b>, <b>Leaderboard</b> &amp; <b>Coach Splits</b>.</p>
      <div class="row" style="margin:0 0 8px">
        ${btn('useGpsGyms', nearbyHasGps ? '📍 Refresh GPS' : '📍 Use My GPS Location', 'style="flex:1"', 'p')}
      </div>
      ${nearbyGpsMsg ? `<small style="display:block;margin-bottom:8px;font-weight:700;color:var(--o)">${esc(nearbyGpsMsg)}</small>` : ''}
      <div style="display:flex;gap:8px">
        <input id="gym-q" value="${esc(nearbyQ)}" placeholder="Search gym name, city or pincode…" style="flex:1">
        ${btn('searchGyms', 'Go', 'style="min-height:46px;padding:0 16px"')}
      </div>`) +
      cards +
      card('Already Have a Gym Token?', `<p class="m" style="margin-bottom:10px">Once your gym owner approves your membership and sends your 8-character token, switch to Gym Member Arena here.</p>${btn('logout', 'Enter Gym Member Token →', 'style="width:100%"', 'p')}`);
  },
  Arena() {
    return window.bmRenderArena ? window.bmRenderArena(GYM) : '<div class="g">Loading Arena…</div>';
  },
  Gym() {
    const m = GYM.member, g = GYM.gym;
    if (m.isSolo) return V.JoinGym();
    const typeLabel = t => ({ 'ready-to-sell': 'In Stock', 'prebooking': 'Prebook', 'pt-package': 'PT Plan' }[t] || t);
    const offer = +(g?.onlineDiscountFlat || 0);
    const storeHtml = GYM.products.length ? `<div class="store">${GYM.products.map(p => {
      const out = p.type === 'ready-to-sell' && (+p.quantity || 0) <= 0;
      return `<div role="button" tabindex="0" class="pcard" data-a="openProduct" data-v="${esc(p.id)}"><div class="pimg">${p.imageUrl ? `<img src="${esc(p.imageUrl)}" alt="${esc(p.name)}">` : `<span style="font-size:36px">🛍️</span>`}</div><div class="pb"><small style="color:var(--o);font-weight:700;font-size:10px;text-transform:uppercase">${esc(typeLabel(p.type))}</small><b style="font-size:13.5px;line-height:1.25;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">${esc(p.name)}</b><div style="color:var(--o);font-weight:800;font-size:15px;margin:2px 0 4px">₹${R(p.price)}</div><span class="pbtn ${out ? 'out' : ''}">${out ? 'Sold Out' : 'Buy Now'}</span></div></div>`;
    }).join('')}</div>` : '<small>No products in gym store yet.</small>';

    const ordStatusCls = s => ({ pending: 'warn', ready: 'info', completed: 'ok', cancelled: 'bad' }[s] || '');
    const ordersHtml = (GYM.orders && GYM.orders.length) ? GYM.orders.slice(0, 8).map(o => `<div class="ord-card"><div class="ord-top"><span class="ord-code">${esc(o.orderCode)}</span><span class="chip ${ordStatusCls(o.status)}">${esc(o.statusLabel)}</span></div><div style="display:flex;justify-content:space-between;gap:8px;align-items:center"><div style="min-width:0"><b style="font-size:13.5px">${esc(o.productName)}</b>${o.variantLabel ? ` <small>(${esc(o.variantLabel)})</small>` : ''}<br><small>Self-Pickup · ${o.paymentMethod === 'upi' ? 'Paid Online (UPI)' : 'Pay at Reception'}${o.discountAmount > 0 ? ` · Saved ₹${R(o.discountAmount)}` : ''}</small></div><b style="color:var(--o);flex-shrink:0">₹${R(o.totalAmount)}</b></div><div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px"><small>${esc(o.createdAt || '')}</small>${btn('copyCode', 'Copy Code', `data-v="${esc(o.orderCode)}" style="min-height:28px;padding:3px 9px;font-size:11px"`)}</div></div>`).join('') : '<small>No pickup orders yet. Tap any item above to order.</small>';

    return `<div class="bento">
        <button class="or wide" data-a="scanQr"><small>${esc(g?.gymName || 'Your Gym')}</small><b>${GYM.checkedInToday ? 'Checked In Today ✓' : 'Tap to Scan Gym QR'}</b><small>Streak: ${m.streakCurrent}d (Best ${m.streakMax}d) · Expires ${esc(m.expiryDate || '—')}</small></button>
        <div class="bl"><small>Live Crowd</small><b>${GYM.activeCount}</b><small>last 90 min</small></div>
        <div class="gn"><small>PT Sessions</small><b>${m.ptBalance}</b><small>${esc(m.assignedTrainer || 'No trainer')}</small></div>
      </div>` +
      card('Live Social Feed', (GYM.socialFeed.length ? `<div class="row" style="justify-content:flex-start">${GYM.socialFeed.map(n => `<span class="chip">${esc(n)}</span>`).join('')}</div>` : '<small>Be the first visible member checked in right now!</small>') + `<div class="row" style="margin-top:12px"><span>Ghost Mode <br><small>Hide your name from feed</small></span>${btn('ghost', m.ghostMode ? 'ON' : 'OFF', '', m.ghostMode ? 'p' : '')}</div>`) +
      card('Official Gym PRs (Synced)', `<div class="tiles">${prCard}</div><small>Tap any lift to update your official gym record.</small>`) +
      card('Monthly Leaderboard · ' + esc(GYM.monthLabel), GYM.leaderboard.length ? GYM.leaderboard.map((e, i) => `<div class="row"><span><b>#${i + 1}</b> ${esc(e.name)} ${e.isYou ? '<span class="chip lime">You</span>' : ''}</span><b>${e.count}</b></div>`).join('') : '<small>No check-ins this month yet.</small>') +
      card('Gym Store', (offer > 0 ? `<div style="margin-bottom:10px"><span class="chip ok">Flat ₹${R(offer)} OFF on Online UPI Payment</span></div>` : '') + storeHtml) +
      card('My Pickup Orders', ordersHtml) +
      card('My Gym Pass', `<div class="row"><span>Member Token</span><b style="font-family:monospace">${esc(m.memberToken)}</b></div><div class="row"><span>Referral Code</span><b style="font-family:monospace">${esc(m.referralCode || '')}</b></div>`);
  },
  Profile() {
    const k = [...Array(14)].map((_, i) => R(totals(day(back(13 - i))).kcal));
    const acctSub = GYM.member.isSolo
      ? `Free Home Plan · ${esc(GYM.member.email || GYM.member.memberToken)}`
      : `${esc(GYM.gym?.gymName || '')} · Token ${esc(GYM.member.memberToken)}`;
    const upgradeCard = GYM.member.isSolo
      ? card('🔒 Free Plan Limits', `<div class="row"><span>AI Food Scans</span><b>0 / day</b></div><div class="row"><span>Default Split</span><b>Home Workout</b></div><div class="row"><span>Gym Store &amp; Leaderboard</span><b>Locked</b></div>${btn('go', '📍 Find & Join a Nearby Gym', 'data-v="JoinGym" style="width:100%;margin-top:8px"', 'p')}`)
      : '';
    return card('Cloud Sync & Account', `<div class="row"><span>${esc(GYM.member.name)}<br><small>${acctSub}</small></span><span class="chip ok">☁ ${syncState}</span></div><div class="row">${btn('syncNow', 'Sync Now', '', 'p')}${btn('logout', 'Sign Out')}</div>`) +
      upgradeCard +
      card('My Trainer Plan', btn('begin', 'Run setup wizard', 'style="width:100%"', 'p') + `<div class="row">${btn('numbers','🧮 My Numbers')}${btn('targets','Daily targets')}</div>`) +
      card('App', btn('themeStudio', '✨ Theme Studio (Sky · Velvet · Solar)', 'style="width:100%;margin-bottom:8px"', 'p') + `<div class="row">${btn('theme', isDark() ? '☀️ Light mode' : '🌙 Dark mode')}${btn('enableNotif', (typeof Notification !== 'undefined' && Notification.permission === 'granted') ? '🔔 Alerts ON' : '🔔 Enable Alerts')}${btn('accent','🎨 Colour')}</div>`) +
      card('Calories, last 14 days', chart(k)) +
      card('Body weight (kg)', chart(weights().map(x => x.kg)) + btn('weight', 'Log weight', 'style="margin-top:8px"', 'p')) +
      card('Backup & Data', `<div class="row">${btn('backup','Back up','','p')}${btn('restore','Restore')}${btn('reset','Reset')}</div>`);
  }
};

const NAV = { Home:'M3 11l9-8 9 8v10h-6v-6H9v6H3z', Nutrition:'M7 3v18M4 3v5a3 3 0 006 0V3M18 21V3c-3 2-4 6-3 10h3', Workout:'M3 9v6M7 6v12M17 6v12M21 9v6M7 12h10', Gym:'M12 2l3 7h7l-5.5 4 2 7-6.5-4.5L5.5 20l2-7L2 9h7z', JoinGym:'M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z', Profile:'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c1-5 15-5 16 0' };
const NAV_LABEL = { JoinGym: 'Join Gym', Arena: 'Arena' };
let shown;
function curThemeStyle() {
  const saved = get('themeStyle', null)?.theme;
  if (saved) return saved === 'cyber' ? 'velvet' : saved;
  try { const t = localStorage.getItem('bm_theme') || 'sky'; return t === 'cyber' ? 'velvet' : t; } catch { return 'sky'; }
}
const APP_THEMES = [
  { id:'sky', name:'Sky Glass', tag:'Default', desc:'Frosted sky-blue bento glass, cobalt & orange.', pv:'background:linear-gradient(135deg,#bfe3ff,#edf6ff);border:1.5px solid #fff;', dots:['#e8590c','#2f86ff','#a5e94d'] },
  { id:'velvet', name:'Liquid Velvet', tag:'Liquid Glass', desc:'Fluted violet glass, royal indigo gradients & glossy orchid pills.', pv:'background:repeating-linear-gradient(90deg,rgba(255,255,255,.12) 0 2px,transparent 2px 5px),radial-gradient(circle at 25% 25%,#d880ff,#5a1bd0 60%,#2c077a);border:1.5px solid rgba(255,255,255,.45);', dots:['#df88ff','#8b3bf5','#f3e4ff'] },
  { id:'solar', name:'Solar Brutal', tag:'Editorial Pop', desc:'Warm paper grain, bold ink borders & tactile offset shadows.', pv:'background:#f6eee0;border:2.5px solid #161310;box-shadow:3px 3px 0 #161310;', dots:['#ff5a1f','#1b4dff','#c7f464'] },
];
function render() {
  const th = curThemeStyle();
  document.body.dataset.theme = th;
  try { localStorage.setItem('bm_theme', th); } catch {}
  document.body.classList.toggle('dark', isDark());
  try { localStorage.setItem('bm_dark', isDark() ? '1' : '0'); } catch {}
  if (th === 'sky') {
    const savedSky = get('accent', { c: '' }).c || (() => { try { return localStorage.getItem('bm_hero_color') || '#38bdf8'; } catch { return '#38bdf8'; } })();
    const skyColor = ['#38bdf8','#ff6a1a','#a3e635','#ff5d9e'].includes(savedSky) ? savedSky : '#38bdf8';
    document.documentElement.style.setProperty('--sky', skyColor);
    const meta = document.querySelector('meta[name=theme-color]');
    if (meta) meta.content = isDark() ? '#000000' : skyColor;
    try { localStorage.setItem('bm_hero_color', skyColor); } catch {}
  } else {
    document.documentElement.style.removeProperty('--o');
  }
  $('#app').className = shown === tab ? '' : 'enter';
  shown = tab;
  $('#app').innerHTML = (tab === 'Home' ? '' : `<h1>${NAV_LABEL[tab] || tab}</h1>`) + V[tab]();
  const fab = $('#ig-lib-fab');
  if (fab) fab.hidden = (tab !== 'Home') || !!W || !S.settings.some(x => x.id === 'seen');
  const navTabs = GYM.member.isSolo ? ['Home','Nutrition','Workout','JoinGym','Profile'] : ['Home','Nutrition','Workout','Gym','Profile'];
  $('#nav').innerHTML = navTabs.map(k => btn('go', `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="${NAV[k]}"/></svg>${NAV_LABEL[k] || k}`, `data-v="${k}"`, k === tab ? 'on' : '')).join('');
  if (tab === 'JoinGym' && nearbyGyms === null && !nearbyBusy) fetchNearbyGyms();
  if (tab === 'JoinGym') {
    $('#gym-q')?.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); nearbyQ = e.target.value; fetchNearbyGyms(); } });
  }
  if (tab === 'Library') {
    $('#libt-q')?.addEventListener('input', e => { libTabQ = e.target.value; libTabLimit = 36; render(); const iq = $('#libt-q'); if (iq) { iq.focus(); iq.setSelectionRange(iq.value.length, iq.value.length); } });
    $('#libt-d')?.addEventListener('change', e => { libTabDiff = e.target.value; libTabLimit = 36; render(); });
  }
  if (tab === 'Arena') {
    $('#eco-coach-in')?.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); A.ecoCoachSend(); } });
  }
}
window.render = render;

function sheet(title, fields, save, extra = '') {
  const d = $('#dlg');
  d.innerHTML = `<form><h2>${title}</h2>${fields.map(([k, l, v = '', t = 'number']) => `<label>${l}${Array.isArray(t) ? `<select name="${k}">${t.map(o => `<option value="${esc(o[0])}" ${o[0] === v ? 'selected' : ''}>${esc(o[1])}</option>`).join('')}</select>` : `<input name="${k}" type="${t}" value="${esc(v)}" ${t === 'number' ? 'min="0" max="100000" step="any"' : 'maxlength="60"'} required>`}</label>`).join('')}${extra}<div class="row"><button type="button" data-a="close">Cancel</button><button class="p">Save</button></div></form>`;
  d.querySelector('form').onsubmit = async e => {
    e.preventDefault(); const o = {};
    for (const [k, , , t = 'number'] of fields) { const v = e.target.elements[k].value.trim(); if (!v) return toast('Fill in every field'); o[k] = t === 'number' ? +v : v; }
    try { if (await save(o) === false) return; d.close(); render(); } catch (x) { toast('Could not save: ' + x.message); }
  };
  d.open || d.showModal();
}
const panel = (t, b) => { const d = $('#dlg'); d.innerHTML = `<h2>${t}</h2>${b}<div class="row">${btn('close','Close')}</div>`; d.open || d.showModal(); };
const listHtml = (a, f, s) => a.map(x => `<div class="row"><span>${f(x)}</span>${btn('remove','Delete',`data-s="${s}" data-v="${x.id}"`)}</div>`).join('') || '<small>Nothing saved yet.</small>';
const pre = p => S.settings.filter(x => x.id.startsWith(p));
const newest = a => a.slice().sort((x, y) => y.date.localeCompare(x.date));
const bw = () => weights().pop()?.kg || 70;
const calc = (title, fields, fn) => { panel(title, fields.map(([k, l, v]) => `<label>${l}<input type="number" inputmode="decimal" data-c="${k}" value="${v}"></label>`).join('') + '<p id="out" style="font-weight:700;margin:10px 0"></p>'); const run = () => { const o = {}; document.querySelectorAll('[data-c]').forEach(i => o[i.dataset.c] = +i.value); $('#out').textContent = fn(o); }; $('#dlg').oninput = e => e.target.dataset.c && run(); run(); };
let libLimit = 40;
function library(q = '', m = '', diff = '', reset = true) {
  if (reset) libLimit = 40;
  const ql = q.toLowerCase();
  const src = (GYM.exerciseLibrary && GYM.exerciseLibrary.length)
    ? GYM.exerciseLibrary
    : Object.entries(LIB).flatMap(([g, s]) => s.split(',').map(n => ({ name: n, muscleGroup: g, equipment: 'Gym', difficulty: 'Beginner', movementPattern: 'press', formCues: [] })));
  const all = src.filter(e => (!m || e.muscleGroup === m) && (!diff || e.difficulty === diff) && (!ql || e.name.toLowerCase().includes(ql) || (e.equipment || '').toLowerCase().includes(ql) || (e.secondaryMuscles || '').toLowerCase().includes(ql)));
  const slice = all.slice(0, libLimit);
  $('#lib').innerHTML = slice.map(e => `<div class="row" style="flex-wrap:nowrap">${window.renderBmThumb ? window.renderBmThumb(e) : ''}<span style="flex:1;min-width:0"><b>${esc(e.name)}</b><br><small>${esc(e.muscleGroup)} · ${esc(e.equipment || 'Gym')} · ${esc(e.difficulty || 'Beginner')}</small></span>${btn('demoEx', '▶', `data-n="${esc(e.name)}" style="min-height:34px;padding:4px 10px"`)}${btn('pick', 'Add', `data-v="${esc(e.name)}" style="min-height:34px;padding:4px 10px"`, 'p')}</div>`).join('') + (all.length > libLimit ? `<button data-a="libMore" style="width:100%;margin-top:8px">Show More (${all.length - libLimit} left)</button>` : '') || '<small>No match.</small>';
}
function foodSheet(old) {
  const list = allFoods(), opts = list.map(f => [f.id, f.name + (f.piece ? ` (${f.piece} g each)` : '')]);
  sheet(old ? 'Edit entry' : 'Add food', [['food','Food', old ? old.foodId : list[0].id, opts], ['qty','Quantity', old ? old.g : 100], ['unit','Unit','g',[['g','grams'],['pc','pieces']]], ['meal','Meal', old ? old.meal : mealNow(), MEALS.map(x => [x, x])]], async o => {
    const f = list.find(x => x.id === o.food); if (o.unit === 'pc' && !f.piece) { toast('Use grams for this food'); return false; }
    const g = o.unit === 'pc' ? o.qty * f.piece : o.qty; if (!(g > 0)) { toast('Enter a quantity above zero'); return false; }
    const k = g / 100; await put('foodEntries', { id: old ? old.id : uid(), date: old ? old.date : day(), meal: o.meal, foodId: f.id, name: f.name, g, kcal: f.kcal * k, p: f.p * k, c: f.c * k, f: f.f * k });
  }, `<input id="q" placeholder="Search food">${old ? btn('delFood', 'Delete entry', `type="button" data-v="${old.id}"`) : ''}`);
  $('#q').oninput = e => { const m = opts.filter(o => o[1].toLowerCase().includes(e.target.value.toLowerCase())); $('[name=food]').innerHTML = m.map(o => `<option value="${o[0]}">${esc(o[1])}</option>`).join('') || '<option value="">No match</option>'; };
}
const edit = async f => { const a = active(); f(a); await put('workoutSessions', a); render(); };
async function eat(items) { lastAdd = []; for (const x of items) { const e = { ...x, id: uid(), date: day(), meal: mealNow() }; await put('foodEntries', e); lastAdd.push(e.id); } render(); toast('Added to ' + mealNow()); }

const A = {
  go: d => { tab = d.v; if (tab === 'JoinGym' && nearbyGyms === null && !nearbyBusy) fetchNearbyGyms(); render(); scrollTo(0, 0); },
  ecoOpen: d => { if (window.BM_ECO) window.BM_ECO.subTab = d.v || 'leagues'; tab = 'Arena'; render(); scrollTo(0, 0); },
  ecoTab: d => { window.BM_ECO.subTab = d.v; render(); },
  ecoDietMode: d => { window.BM_ECO.dietMode = d.v; render(); },
  ecoSwapMeal: d => { const k = window.BM_ECO.dietMode + ':' + d.v; window.BM_ECO.swapped[k] = !window.BM_ECO.swapped[k]; render(); },
  ecoChkGroc: d => { window.BM_ECO.checkedGroceries[d.v] = !window.BM_ECO.checkedGroceries[d.v]; try { localStorage.setItem('bm_grocery_chk', JSON.stringify(window.BM_ECO.checkedGroceries)); } catch {} render(); },
  ecoCopyGroceries: async () => {
    const mode = window.BM_ECO.dietMode;
    const items = Object.keys(window.BM_ECO.checkedGroceries).filter(k => k.startsWith(mode + ':')).length;
    const text = `BodyMaxxing ${mode} Weekly Grocery List (₹${window.BM_ECO.dietBudget}/wk):\n` + [...document.querySelectorAll('.eco-chk')].map(el => '• ' + el.textContent.replace(/^[✓○]\s*/, '')).join('\n');
    try { await navigator.clipboard.writeText(text); toast('Grocery list copied for Blinkit/Zepto ✓'); } catch { toast('Could not copy'); }
  },
  ecoFreeze: async () => {
    const res = await fetch('/member/league/freeze', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
    const data = await res.json();
    toast(data.message || 'Done');
    if (res.ok) { GYM.member.streakFreezes = data.streakFreezes; await window.bmFetchEco(render); }
  },
  ecoChallengeJoin: async d => {
    const res = await fetch(`/member/challenges/${d.v}/join`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({}) });
    const data = await res.json();
    toast(data.message || 'Joined!');
    if (res.ok) await window.bmFetchEco(render);
  },
  ecoChallengeLog: d => sheet('Log Challenge Points', [['add_score','Points / Units to add',10],['note','Progress note (optional)','','text']], async o => {
    const res = await fetch(`/member/challenges/${d.v}/join`, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify(o) });
    const data = await res.json();
    toast(data.message || 'Updated!');
    await window.bmFetchEco(render);
  }),
  ecoMakeStory: () => window.bmMakeStoryCard && window.bmMakeStoryCard(GYM),
  ecoPostSubmit: async () => {
    const caption = ($('#eco-post-txt')?.value || '').trim();
    if (!caption) return toast('Write a short caption first');
    const tag = $('#eco-post-tag')?.value || 'Transformation';
    const res = await fetch('/member/feed', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ caption, tag }) });
    const data = await res.json();
    toast(data.message || 'Posted!');
    if (res.ok) await window.bmFetchEco(render);
  },
  ecoLikePost: async d => {
    const res = await fetch(`/member/feed/${d.v}/like`, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
    if (res.ok) await window.bmFetchEco(render);
  },
  ecoCoachQuick: async d => { const el = $('#eco-coach-in'); if (el) el.value = d.v; await A.ecoCoachSend(); },
  ecoCoachSend: async () => {
    const msg = ($('#eco-coach-in')?.value || '').trim();
    if (!msg) return;
    window.BM_ECO.coachBusy = true;
    window.BM_ECO.data.coachHistory.push({ role: 'user', content: msg });
    render();
    try {
      const res = await fetch('/member/ai-coach', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ message: msg }) });
      const data = await res.json();
      window.BM_ECO.data.coachHistory.push({ role: 'assistant', content: data.reply || 'Try again in a moment!' });
    } catch { toast('Coach offline'); }
    window.BM_ECO.coachBusy = false;
    render();
    const box = $('#eco-chat-box'); if (box) box.scrollTop = box.scrollHeight;
  },
  ecoBuyPass: async d => {
    if (!confirm(`Book a 1-Day Trial Pass for ${d.name} at ₹${d.price}?`)) return;
    const res = await fetch('/member/day-pass', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ gym_id: +d.id }) });
    const data = await res.json();
    if (!res.ok) return toast(data.message || 'Could not create pass');
    const p = data.pass;
    panel('🎟 Day Pass Confirmed!', `<div style="text-align:center"><div style="font-family:monospace;font-size:28px;font-weight:900;color:var(--o);margin:8px 0">${esc(p.passCode)}</div><p class="m">${esc(p.gymName)} · Valid ${esc(p.validDate)} · ₹${p.amountPaid}</p><small style="display:block;margin:8px 0 12px">Show this code at reception to redeem your 1-day trial.</small>${data.upiLink ? `<a href="${data.upiLink}" class="p" style="display:flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;min-height:46px;font-weight:800;margin-bottom:8px">Pay ₹${p.amountPaid} via UPI App</a>` : ''}</div>`);
  },
  ecoBookTrainer: (d) => sheet(`${d.type === 'form_check' ? 'Form Check' : '1:1 Coaching'} · ${d.name}`, [
    ['goal_note', 'Your Goal / Focus', '', 'text'],
    ...(d.type === 'form_check' ? [['video_url', 'Lift Video Link (YouTube/Drive)', '', 'text']] : []),
  ], async o => {
    const res = await fetch('/member/trainers/book', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ trainer_id: +d.id, type: d.type, ...o }) });
    const data = await res.json();
    toast(data.message || 'Booked!');
    await window.bmFetchEco(render);
  }),
  ecoOrderDrop: (d) => sheet(`Order ${d.name} (₹${d.price})`, [
    ['phone', 'Mobile Number', GYM.member.whatsappNumber?.startsWith('+') ? GYM.member.whatsappNumber : '', 'text'],
    ['shipping_address', 'Full Delivery Address & Pincode', '', 'text'],
  ], async o => {
    const res = await fetch('/member/dropship/order', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ product_id: +d.id, ...o }) });
    const data = await res.json();
    toast(data.message || 'Order placed!');
    await window.bmFetchEco(render);
  }),
  ecoQuickSteps: async d => {
    const cur = +(window.BM_ECO.data?.health?.stepsToday || 0);
    const val = +d.v === 10000 ? 10000 : cur + (+d.v);
    await A.ecoSyncStepsVal(val, $('#eco-steps-src')?.value || 'Health Connect');
  },
  ecoSyncSteps: async () => {
    const val = +($('#eco-steps-in')?.value || 0);
    await A.ecoSyncStepsVal(val, $('#eco-steps-src')?.value || 'Health Connect');
  },
  ecoSyncStepsVal: async (steps, source) => {
    const res = await fetch('/member/health/sync', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ steps, source }) });
    const data = await res.json();
    toast(data.message || 'Synced!');
    if (res.ok) { GYM.member.stepsToday = data.stepsToday; await window.bmFetchEco(render); }
  },
  ecoToggleSensor: async () => {
    const E = window.BM_ECO;
    if (E.sensorActive) { E.sensorActive = false; window.removeEventListener('devicemotion', window._bmStepFn); render(); return; }
    if (typeof DeviceMotionEvent === 'undefined') return toast('Motion sensor not supported on this device.');
    try { if (typeof DeviceMotionEvent.requestPermission === 'function') { const p = await DeviceMotionEvent.requestPermission(); if (p !== 'granted') return toast('Motion permission denied'); } } catch {}
    let lastMag = 0;
    window._bmStepFn = (e) => {
      const a = e.accelerationIncludingGravity; if (!a) return;
      const mag = Math.hypot(a.x || 0, a.y || 0, a.z || 0);
      if (Math.abs(mag - lastMag) > 4.2) { E.data.health.stepsToday = (E.data.health.stepsToday || 0) + 1; }
      lastMag = mag;
    };
    window.addEventListener('devicemotion', window._bmStepFn);
    E.sensorActive = true;
    toast('Live step counter active! Walk to count steps.');
    render();
  },
  searchGyms: () => { nearbyQ = ($('#gym-q')?.value || '').trim(); fetchNearbyGyms(); },
  useGpsGyms: () => {
    if (!navigator.geolocation) { nearbyGpsMsg = 'GPS not supported on this device. Search by city or pincode.'; render(); return; }
    nearbyGpsMsg = 'Detecting your GPS location…';
    render();
    navigator.geolocation.getCurrentPosition(
      pos => {
        nearbyLat = pos.coords.latitude;
        nearbyLng = pos.coords.longitude;
        nearbyHasGps = true;
        nearbyGpsMsg = 'Sorted by distance from your GPS location ✓';
        fetchNearbyGyms();
      },
      () => {
        nearbyGpsMsg = 'Location permission denied. Search by city or pincode instead.';
        render();
      },
      { enableHighAccuracy: true, timeout: 10000 }
    );
  },
  close: () => { if (qrScanner) { try { qrScanner.clear(); } catch {} qrScanner = null; } $('#dlg').close(); },
  syncNow: () => pushCloudSync(false),
  logout: () => $('#logout-form').submit(),
  copyUpi: async d => { await navigator.clipboard.writeText(d.v); toast('UPI ID copied ✓'); },
  quickCheckin: async () => {
    const res = await fetch('/member/checkin/json', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ gym_id: GYM.gym?.id || '' }) });
    const data = await res.json();
    if (data.context) GYM = { ...GYM, ...data.context };
    toast(data.message || 'Updated'); render();
  },
  scanQr: () => {
    panel('Scan Gym QR', `<div id="qr-reader" style="border-radius:14px;overflow:hidden"></div><div class="row">${btn('quickCheckin', 'Quick Check-In Instead', '', 'p')}</div>`);
    try {
      qrScanner = new Html5QrcodeScanner('qr-reader', { fps: 10, qrbox: 200 }, false);
      qrScanner.render(async txt => {
        try { qrScanner.clear(); } catch {} qrScanner = null;
        const res = await fetch('/member/checkin/json', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ gym_id: txt.trim() }) });
        const data = await res.json();
        if (data.context) GYM = { ...GYM, ...data.context };
        $('#dlg').close(); toast(data.message || 'Checked in!'); render();
      }, () => {});
    } catch {}
  },
  ghost: async () => {
    const res = await fetch('/member/ghost-mode/json', { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
    const data = await res.json(); GYM.member.ghostMode = !!data.ghostMode; toast(data.message); render();
  },
  logPr: d => sheet('Log PR: ' + d.v, [['weight', 'Weight (kg)', (GYM.member.prs || []).find(p => p.exercise === d.v)?.weight || '']], async o => {
    const res = await fetch('/member/prs/json', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }, body: JSON.stringify({ exercise: d.v, weight: o.weight }) });
    const data = await res.json();
    if (data.prs) GYM.member.prs = data.prs;
    toast(data.message || 'Saved');
  }),
  begin: () => { W = { ...DEF, ...get('user', {}) }; step = 0; tab = 'Home'; render(); scrollTo(0, 0); },
  wpick: d => { W[d.k] = d.v; render(); },
  wback: () => { if (step) step--; else W = null; render(); },
  wskip: async () => { W = null; await put('settings', { id: 'seen' }); render(); },
  wnext: async () => {
    if (step === 0 && !(W.name.trim() && W.age >= 13 && W.age <= 90)) return toast('Enter name and age (13 to 90)');
    if (step === 1 && !(W.h >= 120 && W.h <= 230 && W.w >= 30 && W.w <= 250)) return toast('Check height and weight');
    if (step < 3) { step++; return render(); }
    await put('settings', { ...W, id: 'user' }); await put('settings', targets()); await put('bodyMeasurements', { id: day(), date: day(), kg: +W.w }); if (GYM.member.isSolo && (GYM.gymPlan || []).length) { for (const gp of GYM.gymPlan) { await put('workoutPlans', { id: 'd' + gp.dayOfWeek, name: gp.dayTitle, ex: (gp.exercises || []).map(e => ({ name: e.name, sets: +e.sets || 3, reps: +e.reps || 12, rest: +e.rest || 60, essential: !!e.essential })) }); } } else { await makePlan(); } await buildDiet(W.food || 'Veg'); await put('settings', { id: 'seen' }); W = null; render(); toast('Your plan is ready ✓'); sendAppNotification('Plan Ready!', 'Your daily calories, protein & water targets are synced.');
  },
  copyCode: d => navigator.clipboard?.writeText(d.v).then(() => toast('Pickup code copied ✓')),
  openProduct: d => openProductSheet(d.v),
  psClose: () => $('#pSheet')?.close(),
  psQty: d => {
    if (!psState.product) return;
    const max = psState.product.type === 'ready-to-sell' ? Math.max(1, +psState.product.quantity || 1) : 20;
    psState.qty = Math.max(1, Math.min(max, psState.qty + (+d.v)));
    renderProductSheetView();
  },
  psVar: d => {
    const v = (psState.product?.variants || [])[+d.i];
    if (!v) return;
    psState.variantLabel = v.size;
    psState.unitPrice = +v.price;
    renderProductSheetView();
  },
  psGoCheckout: () => { psState.step = 'checkout'; renderProductSheetView(); },
  psBackView: () => { psState.step = 'view'; renderProductSheetView(); },
  psPayMethod: d => { psState.paymentMethod = d.v; renderProductSheetView(); },
  psSubmit: () => submitPickupOrder(),
  mealMode: d => { mealFilterMode = d.v; render(); },
  openMeal: d => {
    const m = (GYM.adminMeals || []).find(x => String(x.id) === String(d.v));
    if (!m) return;
    const dlg = $('#dlg');
    dlg.innerHTML = `<div class="dlg-handle"></div><div style="text-align:center">${m.imageUrl ? `<div style="height:190px;background:#fff;border-radius:18px;display:flex;align-items:center;justify-content:center;padding:10px;border:1px solid var(--line);margin-bottom:12px"><img src="${esc(m.imageUrl)}" style="max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain"></div>` : ''}<span class="chip lime">${esc(m.category)}</span><h2 style="font-size:21px;margin:8px 0 2px">${esc(m.name)}</h2><small>${esc(m.servingLabel)} · <b style="color:var(--o)">${R(m.calories)} kcal</b></small></div>${macroDonutSvg(m.protein_g, m.carbs_g, m.fat_g, m.fiber_g)}<button type="button" class="p eat-fab" data-a="eatAdminMeal" data-v="${esc(m.id)}">Eat · +${R(m.calories)} kcal</button>`;
    dlg.open || dlg.showModal();
  },
  eatAdminMeal: async d => {
    const m = (GYM.adminMeals || []).find(x => String(x.id) === String(d.v));
    if (!m) return;
    await put('foodEntries', {
      id: uid(),
      date: day(),
      meal: m.category || mealNow(),
      foodId: 'admin:' + m.id,
      name: m.name,
      g: 100,
      kcal: +m.calories || 0,
      p: +m.protein_g || 0,
      c: +m.carbs_g || 0,
      f: +m.fat_g || 0,
      fiber: +m.fiber_g || 0,
      portion: m.servingLabel || '1 serving'
    });
    $('#dlg').close();
    render();
    toast(`Logged ${m.name} (+${R(m.calories)} kcal) ✓`);
  },
  allTools: () => panel('All Tools', `<div class="tiles">${TOOLS.map(([x, i, l]) => `<button data-a="${x}"><span class="pic">${i}</span>${l}</button>`).join('')}</div>`),
  libTabMg: d => { libTabMuscle = d.v; libTabLimit = 36; render(); },
  libTabMore: () => { libTabLimit += 36; render(); },
  addFood: () => foodSheet(),
  scanFood: () => openFoodScanner(),
  scanPickCam: () => $('#scan-cam')?.click(),
  scanPickFile: () => $('#scan-file')?.click(),
  scanRemoveItem: d => { scanItems.splice(+d.i, 1); renderScanReview(); },
  scanAddBlank: () => { scanItems.push({ name:'Custom item', portion_label:'1 serving', estimated_grams:100, base_g:100, base_cal:150, base_p:5, base_c:20, base_f:5, base_fib:2, calories:150, protein_g:5, carbs_g:20, fat_g:5, fiber_g:2 }); renderScanReview(); },
  scanLogMeal: async () => {
    const meal = $('#scan-meal')?.value || mealNow();
    if (!scanItems.length) return toast('Add at least one food item to log.');
    for (const it of scanItems) {
      await put('foodEntries', {
        id: uid(),
        date: day(),
        meal,
        foodId: 'ai:' + uid(),
        name: (it.name || 'Scanned food').trim(),
        g: R(it.estimated_grams || 100),
        kcal: +(+it.calories || 0).toFixed(1),
        p: +(+it.protein_g || 0).toFixed(1),
        c: +(+it.carbs_g || 0).toFixed(1),
        f: +(+it.fat_g || 0).toFixed(1),
        fiber: +(+it.fiber_g || 0).toFixed(1),
        portion: it.portion_label || ''
      });
    }
    const count = scanItems.length;
    scanItems = []; scanPreviewUrl = '';
    $('#dlg').close();
    render();
    toast(`Logged ${count} AI-scanned item${count === 1 ? '' : 's'} to ${meal} ✓`);
  },
  editFood: d => foodSheet(S.foodEntries.find(x => x.id === d.v)),
  delFood: async d => { if (!confirm('Delete this entry?')) return; await del('foodEntries', d.v); $('#dlg').close(); render(); },
  custom: () => sheet('Custom food, per 100 g', [['name','Name','','text'],['kcal','Calories'],['p','Protein g'],['c','Carbs g'],['f','Fat g'],['piece','Grams per piece (0 if none)',0]], o => put('foods', { id: uid(), ...o })),
  eat: d => { const f = allFoods().find(x => x.id === d.v), g = portion(f), k = g / 100; return eat([{ foodId: f.id, name: f.name, g, kcal: f.kcal * k, p: f.p * k, c: f.c * k, f: f.f * k }]); },
  eatMeal: d => eat(S.recipes.find(x => x.id === d.v).items),
  undoEat: async () => { for (const id of lastAdd) await del('foodEntries', id); lastAdd = []; render(); },
  more: () => { showAll = !showAll; render(); },
  saveMeal: d => sheet('Save meal', [['name','Meal name','My ' + d.v.toLowerCase(),'text']], o => put('recipes', { id: uid(), name: o.name, items: totals(day()).e.filter(x => x.meal === d.v) })),
  photo: () => { $('#dlg').innerHTML = `<h2>Food photo</h2><label>Food<select id="pf">${allFoods().map(f => `<option value="${f.id}">${esc(f.name)}</option>`).join('')}</select></label><input type="file" id="pi" accept="image/*"><div class="row">${btn('close','Cancel')}${btn('savePhoto','Save','','p')}</div>`; $('#dlg').showModal(); },
  savePhoto: async () => { const file = $('#pi').files[0]; if (!file) return toast('Choose a photo'); const im = await createImageBitmap(file), c = document.createElement('canvas'), s = Math.min(im.width, im.height); c.width = c.height = 160; c.getContext('2d').drawImage(im, (im.width - s) / 2, (im.height - s) / 2, s, s, 0, 0, 160, 160); await put('settings', { id: 'img:' + $('#pf').value, img: c.toDataURL('image/jpeg', .8) }); $('#dlg').close(); render(); },
  water: async d => { await put('waterEntries', { id: uid(), date: day(), ml: +d.v, t: Date.now() }); render(); },
  customWater: () => sheet('Add water', [['ml','Millilitres',200]], o => put('waterEntries', { id: uid(), date: day(), ml: o.ml, t: Date.now() })),
  undoWater: async () => { const l = S.waterEntries.filter(x => x.date === day()).sort((a, b) => b.t - a.t)[0]; if (l) { await del('waterEntries', l.id); render(); } },
  weight: () => sheet('Log weight', [['kg','Weight in kg', weights().pop()?.kg || '']], o => put('bodyMeasurements', { id: day(), date: day(), kg: o.kg })),
  targets: () => { const g = cfg(); sheet('Daily targets', [['kcal','Calories',g.kcal],['protein','Protein g',g.protein],['carbs','Carbs g',g.carbs],['fat','Fat g',g.fat],['water','Water ml',g.water],['weekly','Workouts per week',g.weekly]], o => { if (Object.values(o).some(v => v < 1)) { toast('Targets must be at least 1'); return false; } return put('settings', { id: 'main', ...o }); }); },
  dayview: d => { const t = totals(d.v), w = finished().filter(x => day(new Date(x.start)) === d.v); panel(d.v, macros(t) + `<p>${R(t.kcal)} kcal, ${t.e.length} foods, ${w.length} workouts</p>` + t.e.map(x => `<div class="row"><span>${esc(x.name)}</span><small>${R(x.kcal)} kcal</small></div>`).join('')); },
  theme: async () => { await put('settings', { id: 'theme', dark: !isDark() }); render(); },
  cycleTheme: async () => {
    const order = ['sky', 'solar', 'velvet'];
    const labels = { sky: 'Day · Sky Glass', solar: 'Evening · Solar Brutal', velvet: 'Night · Liquid Velvet' };
    const icons = { sky: '☀️', solar: '🌅', velvet: '🌙' };
    const cur = curThemeStyle();
    const next = order[(order.indexOf(cur) + 1) % order.length];
    const tog = $('.bm-sky-toggle');
    if (tog) {
      tog.dataset.state = next;
      const kn = tog.querySelector('.bm-sky-knob');
      if (kn) kn.textContent = icons[next];
    }
    await put('settings', { id: 'themeStyle', theme: next });
    try { localStorage.setItem('bm_theme', next); } catch {}
    document.body.dataset.theme = next;
    setTimeout(() => { render(); toast(labels[next]); }, 320);
  },
  themeStudio: () => {
    const cur = curThemeStyle();
    panel('✨ Theme Studio', `<p class="m" style="margin-bottom:12px">Pick your vibe — transforms colors, cards, animations &amp; controls instantly.</p>` + APP_THEMES.map(t => `<button type="button" class="ts-card ${cur === t.id ? 'on' : ''}" data-a="setThemeStyle" data-v="${t.id}"><div style="width:62px;height:50px;border-radius:12px;flex-shrink:0;position:relative;${t.pv}"><div style="position:absolute;bottom:5px;left:5px;display:flex;gap:3px">${t.dots.map(c => `<span style="width:10px;height:10px;border-radius:99px;background:${c};border:1px solid rgba(0,0,0,.2)"></span>`).join('')}</div></div><div style="flex:1;min-width:0"><div style="display:flex;align-items:center;gap:6px"><b style="font-size:14.5px">${t.name}</b><span class="chip" style="font-size:9.5px;padding:2px 7px;transform:none;box-shadow:none">${t.tag}</span></div><small style="display:block;margin-top:2px;font-size:11.5px;line-height:1.3">${t.desc}</small></div><span style="width:24px;height:24px;border-radius:99px;display:grid;place-items:center;flex-shrink:0;font-size:12px;font-weight:800;${cur === t.id ? 'background:var(--o);color:#fff' : 'border:1.5px solid var(--line)'}">${cur === t.id ? '✓' : ''}</span></button>`).join(''));
  },
  setThemeStyle: async d => {
    await put('settings', { id: 'themeStyle', theme: d.v });
    try { localStorage.setItem('bm_theme', d.v); } catch {}
    document.body.dataset.theme = d.v;
    render();
    A.themeStudio();
    toast((APP_THEMES.find(x => x.id === d.v)?.name || 'Theme') + ' activated ✨');
  },
  accent: () => {
    const cur = get('accent', { c: '' }).c || (() => { try { return localStorage.getItem('bm_hero_color') || '#38bdf8'; } catch { return '#38bdf8'; } })();
    const cols = [['#38bdf8','Sky'],['#ff6a1a','Orange'],['#a3e635','Lime'],['#ff5d9e','Pink']];
    panel('App Colour', `<small style="display:block;margin-bottom:6px">Blends smoothly across Home and every tab.</small><div class="sky-sw-grid">${cols.map(([c, lbl]) => `<button type="button" class="sky-sw-btn ${cur === c ? 'on' : ''}" data-a="setAccent" data-v="${c}" style="background:${c}">${lbl}</button>`).join('')}</div>`);
  },
  setAccent: async d => {
    await put('settings', { id: 'accent', c: d.v });
    await put('settings', { id: 'themeStyle', theme: 'sky' });
    try { localStorage.setItem('bm_hero_color', d.v); localStorage.setItem('bm_theme', 'sky'); } catch {}
    document.body.dataset.theme = 'sky';
    document.documentElement.style.setProperty('--sky', d.v);
    const meta = document.querySelector('meta[name=theme-color]');
    if (meta && !isDark()) meta.content = d.v;
    $('#dlg').close();
    render();
    toast('Colour updated ✓');
  },
  enableNotif: async () => {
    if (typeof Notification === 'undefined') {
      toast('Notifications enabled inside APK wrapper!');
      return;
    }
    const perm = await Notification.requestPermission();
    if (perm === 'granted') {
      sendAppNotification('BodyMaxxing Alerts Active 🔔', 'You will get workout, meal, streak & order alerts.');
      toast('App notifications enabled ✓');
    } else {
      toast('Allow notifications in browser/app settings.');
    }
    render();
  },
  numbers: () => { const u = me(); if (!u) { $('#dlg').open && $('#dlg').close(); return A.begin(); } const n = nums(u), row = (a, b, c = '') => `<div class="row"><span>${a}${c ? `<br><small>${c}</small>` : ''}</span><b>${b}</b></div>`; panel('My Numbers', `<label>Activity level<div class="tiles">${[['Low','Sedentary'],['Medium','Moderate'],['High','6+ days/wk']].map(([k, t]) => btn('act', `${k}<br>${t}`, `data-v="${k}"`, k === n.act ? 'p' : '')).join('')}</div></label><div class="wiz-tier-grid"><div class="wiz-plan-box ${u.goal==='Lose fat'?'active':''}"><small>Fat Loss</small><b>${n.fatLoss}</b><small>kcal</small></div><div class="wiz-plan-box ${u.goal==='Stay fit'?'active':''}"><small>Maintain</small><b>${n.maintain}</b><small>kcal</small></div><div class="wiz-plan-box ${u.goal==='Build muscle'||u.goal==='Get stronger'?'active':''}"><small>Bulk</small><b>${n.bulk}</b><small>kcal</small></div></div><div class="g">${row('Protein Target', `${n.protein} g`, `${n.pMin}–${n.pMax} g (1.5–2×/kg)`)}${row('Fat', n.fat + ' g')}${row('Carbs', n.carbs + ' g')}${row('Water (min 3 L)', (n.water / 1000).toFixed(1) + ' L')}${row('BMI', n.bmi, n.how)}</div>${btn('useNums','Use these targets','style="width:100%"','p')}`); },
  act: async d => { await put('settings', { ...S.settings.find(x => x.id === 'user'), act: d.v }); A.numbers(); },
  useNums: async () => { const u = me(), n = nums(u); await put('settings', { id: 'main', kcal: n.kcal, protein: n.protein, fat: n.fat, carbs: n.carbs, water: n.water, weekly: +u.days }); $('#dlg').close(); render(); toast('Targets updated ✓'); },
  diet: () => { const d = diet(); panel('My Diet', `<div class="row">${Object.keys(DIETS).map(k => btn('dietSet', k, `data-v="${k}"`)).join('')}</div>` + MEALS.map(m => { const it = d.meals[m] || [], tot = k => R(sum(it, x => (allFoods().find(f => f.id === x.foodId)?.[k] || 0) * x.g / 100)); return `<div class="g"><h2>${m} <small>${tot('kcal')} kcal, ${tot('p')}g P</small></h2>${it.map((x, i) => `<div class="row"><span>${esc(allFoods().find(f => f.id === x.foodId)?.name || 'Food')} <small>${x.g}g</small></span>${btn('dietDel','×',`data-m="${m}" data-i="${i}"`)}</div>`).join('')}<div class="row">${btn('dietAdd','+ Food',`data-m="${m}"`)}${it.length ? btn('dietEat','Ate it ✓',`data-m="${m}"`,'p') : ''}</div></div>`; }).join('')); },
  dietSet: async d => { if (!confirm('Replace your diet with this sample?')) return; await buildDiet(d.v); A.diet(); },
  dietAdd: d => sheet(d.m + ': add food', [['food','Food',allFoods()[0].id,allFoods().map(f => [f.id,f.name])],['g','Grams',100]], async o => { if (!(o.g > 0)) return false; const x = diet(), m = d.m; await put('settings', { ...x, meals: { ...x.meals, [m]: [...(x.meals[m] || []), { foodId: o.food, g: o.g }] } }); setTimeout(A.diet); }),
  dietDel: async d => { const x = diet(); x.meals[d.m].splice(d.i, 1); await put('settings', x); A.diet(); },
  dietEat: async d => { for (const x of diet().meals[d.m]) await logItem(x, d.m); $('#dlg').close(); render(); toast(d.m + ' added ✓'); },
  splits: () => panel('Choose Split', Object.keys(SPLITS).map(k => `<div class="row">${btn('split', k, `data-v="${k}" style="width:100%"`)}</div>`).join('')),
  split: async d => { if (!confirm('Replace your weekly plan?')) return; for (let i = 0; i < 7; i++) { const n = SPLITS[d.v][i]; await put('workoutPlans', { id: 'd' + i, name: n, ex: DAYSET[n] ? DAYSET[n].split(',').map(name => ({ name, sets: 3, reps: 10, rest: 90 })) : [] }); } $('#dlg').close(); tab = 'Workout'; render(); },
  renameDay: d => { const p = plan(+d.d); sheet('Rename day', [['name','Name',p.name,'text']], o => put('workoutPlans', { ...p, name: o.name })); },
  editEx: d => { const p = plan(+d.d), i = +d.i, e = p.ex[i] || { name:'', sets:3, reps:10, rest:90 }; sheet('Exercise', [['name','Name',e.name,'text'],['sets','Sets',e.sets],['reps','Reps',e.reps],['rest','Rest seconds',e.rest]], o => { if (o.sets < 1 || o.sets > 20) return false; const ex = [...p.ex]; ex[i < 0 ? ex.length : i] = o; return put('workoutPlans', { ...p, ex }); }, i < 0 ? '' : btn('delEx','Remove',`type="button" data-d="${d.d}" data-i="${i}"`) + btn('moveUp','Move up',`type="button" data-d="${d.d}" data-i="${i}"`)); },
  delEx: async d => { const p = plan(+d.d); await put('workoutPlans', { ...p, ex: p.ex.filter((_, i) => i != d.i) }); $('#dlg').close(); render(); },
  moveUp: async d => { const p = plan(+d.d), i = +d.i; if (!i) return; const ex = [...p.ex]; [ex[i - 1], ex[i]] = [ex[i], ex[i - 1]]; await put('workoutPlans', { ...p, ex }); $('#dlg').close(); render(); },
  start: async d => { const p = plan(+d.d); await put('workoutSessions', { id: uid(), name: p.name, start: Date.now(), end: 0, ex: p.ex.map(e => { const last = history(e.name)[0] || []; return { name: e.name, rest: e.rest, sets: Array.from({ length: e.sets }, (_, i) => ({ kg: last[i]?.kg || 0, reps: last[i]?.reps || e.reps, done: false })) }; }) }); render(); scrollTo(0, 0); },
  addSet: d => edit(a => { const s = a.ex[d.i].sets; s.push({ ...(s.at(-1) || { kg: 0, reps: 10 }), done: false }); }),
  delSet: d => edit(a => a.ex[d.i].sets.splice(d.j, 1)),
  tick: d => { audio = audio || new AudioContext(); audio.resume(); return edit(a => { const e = a.ex[d.i], s = e.sets[d.j]; s.done = !s.done; if (s.done) restEnd = Date.now() + e.rest * 1000; }); },
  apply: d => { const x = advise(active().ex[d.i].name); return edit(a => a.ex[d.i].sets.forEach(s => { if (!s.done) { s.kg = x.kg; s.reps = x.reps; } })); },
  stopRest: () => { restEnd = 0; $('#rest').hidden = true; },
  finish: async () => { const a = active(); if (!a.ex.some(e => e.sets.some(s => s.done))) return toast('Complete a set first'); a.end = Date.now(); await put('workoutSessions', a); A.stopRest(); toast(`Saved: ${R((a.end - a.start) / 6e4)} min, ${R(volume(a))} kg`); render(); },
  discard: async () => { if (confirm('Discard this workout?')) { await del('workoutSessions', active().id); A.stopRest(); render(); } },
  remove: async d => { if (!confirm('Delete this item?')) return; await del(d.s, d.v); $('#dlg').close(); render(); },
  libMore: () => { libLimit += 40; library($('#ls').value, $('#lm').value, $('#ld').value, false); },
  lib: () => {
    const src = (GYM.exerciseLibrary && GYM.exerciseLibrary.length) ? GYM.exerciseLibrary : Object.keys(LIB).map(k => ({ muscleGroup: k }));
    const groups = [...new Set(src.map(e => e.muscleGroup))];
    panel(`Exercise Library (${(GYM.exerciseLibrary||[]).length.toLocaleString()})`, `<input id="ls" placeholder="Search 1,300+ exercises or equipment" style="margin-bottom:8px"><div class="row" style="margin:0 0 8px"><select id="lm"><option value="">All muscles</option>${groups.map(k => `<option>${esc(k)}</option>`).join('')}</select><select id="ld"><option value="">All levels</option><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></div><div id="lib"></div>`);
    $('#ls').oninput = $('#lm').onchange = $('#ld').onchange = () => library($('#ls').value, $('#lm').value, $('#ld').value, true);
    library('', '', '', true);
  },
  demoEx: d => {
    const ex = findEx(d.n) || { name: d.n, muscleGroup: 'Full Body', equipment: 'Gym', difficulty: 'Beginner', movementPattern: 'press', tempo: '2-1-2-0' };
    const demoHtml = window.renderBmDemo ? window.renderBmDemo(ex) : '';
    const dlg = $('#dlg');
    dlg.innerHTML = `<div class="dlg-handle"></div><div class="row" style="margin:0 0 8px"><h2 style="margin:0;font-size:18px;flex:1;min-width:0">${esc(ex.name)}</h2>${btn('close','×','style="min-height:36px;width:36px;padding:0;border-radius:99px"')}</div>${demoHtml}<div class="row" style="margin:12px 0;justify-content:flex-start"><span class="chip lime">${esc(ex.muscleGroup)}</span><span class="chip">${esc(ex.equipment || 'Gym')}</span><span class="chip">${esc(ex.difficulty || 'Beginner')}</span></div>${ex.secondaryMuscles ? `<small style="display:block;margin-bottom:10px">Also works: ${esc(ex.secondaryMuscles)}</small>` : ''}${btn('pick', '+ Add to My Workout', `data-v="${esc(ex.name)}" style="width:100%"`, 'p')}`;
    dlg.open || dlg.showModal();
  },
  applyGymPlan: async () => {
    if (!GYM.gymPlan || !GYM.gymPlan.length) return toast('Your gym owner has not set a plan yet');
    if (!confirm('Load your gym owner\'s essential 7-day plan? Your old workout history stays safe.')) return;
    for (const gp of GYM.gymPlan) {
      await put('workoutPlans', {
        id: 'd' + gp.dayOfWeek,
        name: gp.dayTitle,
        ex: (gp.exercises || []).map(e => ({ name: e.name, sets: +e.sets || 3, reps: +e.reps || 10, rest: +e.rest || 90, essential: !!e.essential, notes: e.notes || '' }))
      });
    }
    render();
    toast('Gym Coach Essential Plan loaded ✓');
  },
  pick: d => sheet('Add ' + d.v, [['day','Workout day',String(new Date().getDay()),[0,1,2,3,4,5,6].map(i => [String(i), ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'][i] + ': ' + plan(i).name])],['sets','Sets',3],['reps','Reps',10],['rest','Rest seconds',90]], o => { const p = plan(+o.day); if (o.sets < 1 || o.sets > 20) return false; return put('workoutPlans', { ...p, ex: [...p.ex, { name: d.v, sets: o.sets, reps: o.reps, rest: o.rest }] }); }),
  cardio: () => panel('Cardio', btn('addCardio','Log cardio','','p') + listHtml(newest(S.cardioEntries), x => `${x.type}, ${x.min} min<br><small>${x.date}: ${x.km} km, ~${x.kcal} kcal</small>`, 'cardioEntries')),
  addCardio: () => sheet('Log cardio', [['type','Type','Running',['Running','Walking','Cycling','Treadmill','Stairmaster'].map(x => [x, x])],['min','Minutes',30],['km','Distance km',0]], o => { if (!(o.min > 0)) return false; const met = { Running:9.8, Walking:3.5, Cycling:7.5, Treadmill:8, Stairmaster:9 }[o.type]; return put('cardioEntries', { id: uid(), date: day(), ...o, kcal: R(met * 3.5 * bw() / 200 * o.min) }); }),
  sleep: () => panel('Sleep', btn('addSleep','Log sleep','','p') + listHtml(newest(S.sleepEntries), x => `${x.date}: ${Math.floor(x.min / 60)}h ${x.min % 60}m<br><small>${x.bed} to ${x.wake}</small>`, 'sleepEntries')),
  addSleep: () => sheet('Log sleep', [['bed','Bedtime','23:00','time'],['wake','Wake time','07:00','time']], o => { const m = s => +s.slice(0, 2) * 60 + +s.slice(3); return put('sleepEntries', { id: day(), date: day(), ...o, min: (m(o.wake) - m(o.bed) + 1440) % 1440 }); }),
  measure: () => panel('Body measurements', btn('addMeasure','Add measurements','','p') + listHtml(newest(S.bodyMeasurements.filter(x => !x.kg)), x => `${x.date}<br><small>Chest ${x.chest}, waist ${x.waist}, arms ${x.arms}, thighs ${x.thighs}, fat ${x.fat}%</small>`, 'bodyMeasurements')),
  addMeasure: () => sheet('Measurements (0 to skip)', ['height','chest','waist','arms','thighs','shoulders','fat'].map(k => [k, k === 'fat' ? 'Body fat %' : k[0].toUpperCase() + k.slice(1) + ' cm', 0]), o => put('bodyMeasurements', { id: 'm' + day(), date: day(), ...o })),
  supps: () => panel('Supplements today', btn('addSupp','Add supplement','','p') + pre('sup:').map(s => `<div class="row">${btn('take', (s.taken === day() ? '✓ ' : '') + esc(s.name), `data-v="${s.id}"`, s.taken === day() ? 'p' : '')}${btn('remove','Delete',`data-s="settings" data-v="${s.id}"`)}</div>`).join('')),
  addSupp: () => sheet('Add supplement', [['name','Name and dose','','text']], o => put('settings', { id: 'sup:' + uid(), name: o.name })),
  take: async d => { const s = S.settings.find(x => x.id === d.v); await put('settings', { ...s, taken: s.taken === day() ? '' : day() }); A.supps(); },
  notes: () => panel('Gym notes', btn('addNote','New note','','p') + listHtml(newest(pre('note:')), x => `${esc(x.text)}<br><small>${x.date}</small>`, 'settings')),
  addNote: () => sheet('New note', [['text','Note','','text']], o => put('settings', { id: 'note:' + uid(), date: day(), text: o.text })),
  cal: () => { const n = new Date(), y = n.getFullYear(), m = n.getMonth(), doneSet = new Set(finished().map(w => day(new Date(w.start)))); panel(n.toLocaleString('en', { month:'long', year:'numeric' }), `<div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;text-align:center">${[...'SMTWTFS'].map(x => `<small>${x}</small>`).join('')}${'<i></i>'.repeat(new Date(y, m, 1).getDay())}${[...Array(new Date(y, m + 1, 0).getDate())].map((_, i) => `<span class="${doneSet.has(day(new Date(y, m, i + 1))) ? 'p' : ''}" style="border-radius:10px;padding:7px 0">${i + 1}</span>`).join('')}</div>`); },
  stopwatch: () => panel('Stopwatch', `<h1 id="sw" style="text-align:center">0:00.0</h1><div class="row">${btn('swStart','Start','','p')}${btn('swStop','Stop')}</div>`),
  swStart: () => { swStart = Date.now(); }, swStop: () => { swStart = 0; },
  plates: () => calc('Plate calculator', [['t','Target kg',60],['b','Bar kg',20]], o => { let r = (o.t - o.b) / 2; if (r < 0) return 'Target below bar weight.'; const out = []; for (const p of [25,20,15,10,5,2.5,1.25]) while (r >= p) { out.push(p); r -= p; } return `Each side: ${out.join(' + ') || 'no plates'}${r > 0 ? `. ${r.toFixed(2)} kg left.` : ''}`; }),
  orm: () => calc('One-rep max', [['w','Weight kg',60],['r','Reps (1 to 12)',5]], o => o.w > 0 && o.r >= 1 && o.r <= 12 ? `Estimated 1RM: ${R(e1rm({ kg: o.w, reps: o.r }))} kg` : 'Enter weight and 1 to 12 reps.'),
  bmr: () => calc('BMI and BMR', [['w','Weight kg',bw()],['h','Height cm',170],['a','Age',25],['m','Male 1, female 0',1]], o => o.w > 0 && o.h > 0 && o.a > 0 ? `BMI ${(o.w / (o.h / 100) ** 2).toFixed(1)}. BMR ${R(10 * o.w + 6.25 * o.h - 5 * o.a + (o.m ? 5 : -161))} kcal.` : 'Fill all values.'),
  warmup: () => calc('Warm-up sets', [['w','Working weight kg',60]], o => o.w > 0 ? [[.4,10],[.6,6],[.8,3]].map(([p, r]) => `${R(o.w * p / 2.5) * 2.5} kg × ${r}`).join(',  ') : 'Enter a weight.'),
  hiit: () => { stopHiit(); panel('HIIT timer', `<h1 id="hv" style="text-align:center">Ready</h1><label>Work sec<input id="hw" type="number" value="30"></label><label>Rest sec<input id="hr" type="number" value="15"></label><label>Rounds<input id="hn" type="number" value="8"></label><div class="row">${btn('hstart','Start','','p')}${btn('hstop','Stop')}</div>`); },
  hstart: () => { stopHiit(); const w = +$('#hw').value, r = +$('#hr').value, n = +$('#hn').value; if (!(w > 0 && r >= 0 && n > 0)) return toast('Check numbers'); const t0 = Date.now(); let last = ''; play('Beep'); hiit = setInterval(() => { const el = $('#hv'); if (!el || !$('#dlg').open) return stopHiit(); const s = Math.floor((Date.now() - t0) / 1000), i = Math.floor(s / (w + r)), x = s % (w + r); if (i >= n) { el.textContent = 'Done 🎉'; play('Chime'); return stopHiit(); } const phase = x < w ? 'Work' : 'Rest'; if (last && phase !== last) play('Bell'); last = phase; el.textContent = `${phase} ${x < w ? w - x : w + r - x}s · ${i + 1}/${n}`; }, 250); },
  hstop: () => { stopHiit(); $('#hv').textContent = 'Ready'; },
  quickrest: () => panel('Rest timer', `<div class="tiles">${[30,60,90,120,180,300].map(s => btn('restFor', s + 's', `data-v="${s}"`)).join('')}</div>`),
  restFor: d => { restEnd = Date.now() + d.v * 1000; $('#dlg').close(); },
  reminders: () => { const r = rem(); panel('Reminders', `<label>Reminders<select id="ron"><option value="">Off</option><option value="1" ${r.on ? 'selected' : ''}>On</option></select></label>` + r.list.map(([n, t], i) => `<div class="row"><label>${esc(n)}<input type="time" data-r="${i}" value="${t}"></label>${btn('remDel','×',`data-i="${i}"`)}</div>`).join('') + btn('remAdd','+ Reminder') + `<label>Water every (min, 0=off)<input type="number" id="rev" min="0" value="${r.every}"></label><div class="row"><label>From<input type="time" id="rf" value="${r.from}"></label><label>To<input type="time" id="rt" value="${r.to}"></label></div><label>Tune<select id="rtu">${Object.keys(TUNES).map(k => `<option ${k === r.tune ? 'selected' : ''}>${k}</option>`).join('')}</select></label><div class="row">${btn('tune','▶ Test')}${btn('remSave','Save','','p')}</div>`); },
  tune: () => play($('#rtu').value),
  remSave: async () => { const r = rem(), every = +$('#rev').value; if (every && every < 15) return toast('Minimum 15 minutes'); await put('settings', { ...r, on: !!$('#ron').value, every, from: $('#rf').value || r.from, to: $('#rt').value || r.to, tune: $('#rtu').value, list: r.list.map(([n, t], i) => [n, document.querySelector(`[data-r="${i}"]`).value || t]) }); $('#dlg').close(); toast('Reminders saved ✓'); },
  remAdd: () => sheet('New reminder', [['name','Name','','text'],['time','Time','07:00','time']], async o => { const r = rem(); await put('settings', { ...r, list: [...r.list, [o.name, o.time]] }); setTimeout(A.reminders); }),
  remDel: async d => { const r = rem(); r.list.splice(d.i, 1); await put('settings', r); A.reminders(); },
  photos: (d) => {
    const mode = (d && d.mode) || 'mine';
    const list = newest(S.progressPhotos);
    const first = list.length >= 2 ? list[list.length - 1] : null;
    const latest = list.length >= 2 ? list[0] : null;
    const mineHtml = `<label class="g" style="text-align:center;cursor:pointer;display:block;font-weight:800">+ Add Progress Photo<input type="file" id="pp" accept="image/*" hidden></label>` +
      (first && latest ? `<div class="g" style="padding:12px"><div class="row" style="margin:0 0 8px"><b style="font-size:13px">Before → Latest</b><span class="chip lime">${list.length} photos</span></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px"><div style="text-align:center"><img src="${esc(first.img)}" style="width:100%;height:150px;object-fit:cover;border-radius:14px"><small>${first.date}</small></div><div style="text-align:center"><img src="${esc(latest.img)}" style="width:100%;height:150px;object-fit:cover;border-radius:14px"><small>${latest.date}</small></div></div></div>` : '') +
      `<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">${list.map(p => `<div class="g" style="padding:8px;margin:0"><img src="${esc(p.img)}" alt="" style="width:100%;height:130px;object-fit:cover;border-radius:12px"><div class="row" style="margin:4px 0 0"><small>${p.date}</small>${btn('remove','×',`data-s="progressPhotos" data-v="${p.id}" style="min-height:28px;padding:2px 9px;font-size:12px"`)}</div></div>`).join('') || '<div class="g" style="grid-column:1/-1;text-align:center"><small>Upload your first transformation photo above!</small></div>'}</div>`;

    const lb = (GYM.leaderboard || []).map((e, i) => ({ ...e, rank: i + 1 }));
    const boardHtml = GYM.member.isSolo
      ? `<div class="g" style="text-align:center;padding:18px"><b>🔒 Gym Leaderboard Locked</b><small style="display:block;margin:6px 0 12px">Join a partner gym to compete on the Best Progress Leaderboard.</small>${btn('go', '📍 Find a Nearby Gym', 'data-v="JoinGym" onclick="document.getElementById(\'dlg\').close()" style="width:100%"', 'p')}</div>`
      : (lb.length
        ? lb.map(e => `<div class="g" style="padding:12px;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;gap:10px"><div style="display:flex;align-items:center;gap:10px"><span class="chip ${e.rank === 1 ? 'lime' : ''}" style="min-width:34px;text-align:center">${e.rank === 1 ? '🥇' : (e.rank === 2 ? '🥈' : (e.rank === 3 ? '🥉' : '#' + e.rank))}</span><div><b style="font-size:14px">${esc(e.name)} ${e.isYou ? '<span class="chip ok">You</span>' : ''}</b><br><small>${e.count} check-in${e.count === 1 ? '' : 's'} this month</small></div></div><b style="color:var(--o);font-size:16px">${e.count * 10} pts</b></div>`).join('')
        : '<div class="g" style="text-align:center"><small>Check in at your gym to climb the Best Progress Leaderboard!</small></div>');

    panel('Progress Photos', `<div class="dlg-handle"></div><div class="row" style="margin:0 0 12px;gap:8px">${btn('photos','My Photos','data-mode="mine" style="flex:1;min-height:38px;font-size:12px"',mode === 'mine' ? 'p' : '')}${btn('photos','🏆 Best Progress','data-mode="board" style="flex:1;min-height:38px;font-size:12px"',mode === 'board' ? 'p' : '')}</div>` + (mode === 'board' ? boardHtml : mineHtml));
  },
  badges: () => { const n = finished().length, v = sum(finished(), volume); panel('Badges', [['First workout',n>=1],['10 workouts',n>=10],['50 workouts',n>=50],['100 workouts',n>=100],['1,000 kg lifted',v>=1000],['50,000 kg lifted',v>=50000],['4 week streak',streak()>=4],['50 foods logged',S.foodEntries.length>=50]].map(([l, ok]) => `<div class="row"><span>${ok ? '🏆' : '🔒'} ${l}</span></div>`).join('')); },
  records: () => { const n = [...new Set(finished().flatMap(w => w.ex.map(e => e.name)))]; panel('Personal records', n.map(x => `<div class="row"><span><b>${esc(x)}</b><br><small>${records(x)}</small></span></div>`).join('') || '<small>Finish a workout first.</small>'); },
  share: async () => { const w = finished()[0]; if (!w) return toast('Finish a workout first'); const text = `${w.name} done on BodyMaxxing 💪 ${R((w.end - w.start) / 6e4)} min, ${R(volume(w))} kg lifted`; try { navigator.share ? await navigator.share({ text }) : (await navigator.clipboard.writeText(text), toast('Copied ✓')); } catch { panel('Share', `<textarea readonly>${esc(text)}</textarea>`); } },
  copyday: async () => { const d = back(1), y = totals(day(d)).e; if (!y.length) return toast('Nothing logged yesterday'); if (!confirm(`Copy ${y.length} foods from yesterday?`)) return; for (const x of y) await put('foodEntries', { ...x, id: uid(), date: day() }); render(); toast('Copied ✓'); },
  csv: () => { const q = v => `"${String(v).replace(/^[=+\-@]/, "'$&").replace(/"/g, '""')}"`, rows = [['type','date','name','amount','kcal_or_reps'], ...S.foodEntries.map(x => ['food', x.date, x.name, x.g, R(x.kcal)]), ...finished().flatMap(w => w.ex.flatMap(e => e.sets.filter(s => s.done).map(s => ['set', day(new Date(w.start)), e.name, s.kg, s.reps]))), ...S.cardioEntries.map(x => ['cardio', x.date, x.type, x.min, x.kcal])]; const a = document.createElement('a'); const text = rows.map(r => r.map(q).join(',')).join('\n'); a.href = URL.createObjectURL(new Blob([text], { type:'text/csv' })); a.download = `bodymaxxing-${day()}.csv`; a.click(); toast('CSV exported ✓'); },
  backup: () => { const text = JSON.stringify({ app:'irontrack', version:1, data:S }), a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([text], { type:'application/json' })); a.download = `bodymaxxing-${day()}.json`; a.click(); panel('Backup', `<textarea rows="8" readonly>${esc(text)}</textarea>`); },
  restore: () => { $('#dlg').innerHTML = `<h2>Restore</h2><p class="m">Replaces current data and syncs to cloud.</p><input type="file" id="file" accept=".json"><textarea id="paste" rows="5" placeholder="Or paste backup text"></textarea><div class="row">${btn('close','Cancel')}${btn('doRestore','Restore','','p')}</div>`; $('#dlg').showModal(); },
  doRestore: async () => { try { const f = $('#file').files[0], j = JSON.parse(f ? await f.text() : $('#paste').value); if (j.app !== 'irontrack' || !STORES.every(s => Array.isArray(j.data?.[s]))) throw 0; if (!confirm('Replace all data with this backup?')) return; const t = db.transaction(STORES, 'readwrite'), ok = done(t); STORES.forEach(s => { const o = t.objectStore(s); o.clear(); j.data[s].forEach(x => o.put(x)); }); await ok; await load(); await pushCloudSync(true); $('#dlg').close(); render(); toast('Restored & synced ✓'); } catch { toast('Invalid backup file'); } },
  reset: () => sheet('Reset tracker', [['word','Type RESET to erase local & cloud tracker data','','text']], async o => { if (o.word !== 'RESET') { toast('Type RESET exactly'); return false; } const t = db.transaction(STORES, 'readwrite'), ok = done(t); STORES.forEach(s => t.objectStore(s).clear()); await ok; await load(); await pushCloudSync(true); })
};

let scanItems = [], scanPreviewUrl = '', scanCompressedInfo = '';

function macroDonutSvg(p, c, f, fib = 0) {
  const vp = Math.max(0, +p || 0), vc = Math.max(0, +c || 0), vf = Math.max(0, +f || 0), vfib = Math.max(0, +fib || 0);
  const sumG = Math.max(0.1, vp + vc + vf + vfib);
  const circ = 2 * Math.PI * 36;
  const segs = [
    { v: vp, col: '#22c55e', label: 'Protein', u: 'g' },
    { v: vc, col: '#3b82f6', label: 'Carbs', u: 'g' },
    { v: vf, col: '#f97316', label: 'Fat', u: 'g' },
    { v: vfib, col: '#a855f7', label: 'Fiber', u: 'g' },
  ];
  let off = 0;
  const circles = segs.map(s => {
    const len = (s.v / sumG) * circ;
    const svg = `<circle cx="48" cy="48" r="36" fill="none" stroke="${s.col}" stroke-width="12" stroke-dasharray="${len.toFixed(1)} ${(circ - len).toFixed(1)}" stroke-dashoffset="${(-off).toFixed(1)}" transform="rotate(-90 48 48)"/>`;
    off += len;
    return svg;
  }).join('');
  const score = Math.min(100, Math.round(50 + Math.min(35, vp * 1.1) + Math.min(15, vfib * 2.5) - Math.max(0, vf - 25) * 0.8));
  const rating = score >= 82 ? 'Great' : (score >= 65 ? 'Balanced' : 'Light');
  return `<div class="donut-row"><svg width="96" height="96" viewBox="0 0 96 96" style="flex-shrink:0"><circle cx="48" cy="48" r="36" fill="none" stroke="rgba(128,128,128,.16)" stroke-width="12"/>${circles}<text x="48" y="46" text-anchor="middle" fill="var(--ink)" font-size="16" font-weight="800">${score}</text><text x="48" y="59" text-anchor="middle" fill="var(--mute)" font-size="8.5" font-weight="700">${rating}</text></svg><div class="donut-legend">${segs.map(s => `<div><span><i class="dot-p" style="background:${s.col}"></i>${s.label}</span><b>${(+s.v).toFixed(1)} ${s.u}</b></div>`).join('')}</div></div>`;
}

async function fetchNearbyGyms() {
  nearbyBusy = true;
  if (tab === 'JoinGym') render();
  try {
    const params = new URLSearchParams();
    if (nearbyQ) params.set('q', nearbyQ);
    if (nearbyLat != null && nearbyLng != null) {
      params.set('lat', nearbyLat);
      params.set('lng', nearbyLng);
    }
    const res = await fetch('/member/gyms/nearby?' + params.toString(), { headers: { 'Accept': 'application/json' } });
    const data = await res.json();
    if (res.ok && data.ok) {
      nearbyGyms = data.gyms || [];
      nearbyHasGps = !!data.hasGps;
    } else {
      nearbyGyms = [];
    }
  } catch {
    nearbyGyms = [];
  }
  nearbyBusy = false;
  if (tab === 'JoinGym') render();
}

function openFoodScanner() {
  if (GYM.member.isSolo) {
    panel('🔒 AI Plate Scanner', `<div class="dlg-handle"></div><div class="g" style="text-align:center;padding:18px"><b>0 AI Scans on Free Plan</b><small style="display:block;margin:6px 0 14px">Join a BodyMaxxing partner gym near you to unlock 3 daily AI Food Plate Scans, Gym Store pickup &amp; Leaderboard.</small>${btn('go', '📍 Find & Join a Gym', 'data-v="JoinGym" onclick="document.getElementById(\'dlg\').close()" style="width:100%"', 'p')}</div>`);
    return;
  }
  scanItems = [];
  scanPreviewUrl = '';
  scanCompressedInfo = '';
  const remScans = GYM.scanQuota?.remaining ?? 3;
  const lim = GYM.scanQuota?.limit ?? 3;
  const d = $('#dlg');
  d.innerHTML = `
    <div class="dlg-handle"></div>
    <div class="row" style="margin:0 0 12px">
      <h2 style="margin:0;font-size:19px">AI Plate Scanner</h2>
      <span class="chip ${remScans > 0 ? 'lime' : 'bad'}">${remScans}/${lim} left · 12 AM</span>
    </div>
    <input id="scan-cam" type="file" accept="image/*" capture="environment" hidden>
    <input id="scan-file" type="file" accept="image/*" hidden>
    <div id="scan-stage">
      ${remScans > 0 ? `
      <div class="row" style="margin:0">
        <button type="button" class="p" data-a="scanPickCam" style="flex:1;min-height:54px">📷 Camera</button>
        <button type="button" data-a="scanPickFile" style="flex:1;min-height:54px">🖼️ Gallery</button>
      </div>` : `
      <div class="g" style="text-align:center;padding:18px;border-color:#fca5a5">
        <b style="color:#dc2626">Daily limit reached (3/3)</b>
        <small style="display:block;margin-top:4px">Resets automatically at 12:00 AM tonight.</small>
      </div>`}
    </div>
    <div class="row" style="margin-top:12px"><button type="button" data-a="close" style="width:100%">Close</button></div>`;
  $('#scan-cam')?.addEventListener('change', e => e.target.files[0] && handleScanFile(e.target.files[0]));
  $('#scan-file')?.addEventListener('change', e => e.target.files[0] && handleScanFile(e.target.files[0]));
  d.open || d.showModal();
}

function compressImageToJpeg(file, maxDim = 800, quality = 0.7) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onerror = () => reject(new Error('Could not read image file.'));
    reader.onload = () => {
      const img = new Image();
      img.onerror = () => reject(new Error('Invalid image file.'));
      img.onload = () => {
        let { width, height } = img;
        if (width > maxDim || height > maxDim) {
          const ratio = Math.min(maxDim / width, maxDim / height);
          width = Math.round(width * ratio);
          height = Math.round(height * ratio);
        }
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        canvas.getContext('2d').drawImage(img, 0, 0, width, height);
        const dataUrl = canvas.toDataURL('image/jpeg', quality);
        const base64 = dataUrl.split(',')[1];
        const kb = Math.round((base64.length * 3) / 4 / 1024);
        resolve({ base64, dataUrl, mimeType: 'image/jpeg', width, height, kb });
      };
      img.src = reader.result;
    };
    reader.readAsDataURL(file);
  });
}

async function handleScanFile(file) {
  const stage = $('#scan-stage');
  try {
    stage.innerHTML = `<div class="g" style="text-align:center;padding:24px"><b>Compressing image…</b></div>`;
    const c = await compressImageToJpeg(file, 800, 0.7);
    scanPreviewUrl = c.dataUrl;
    scanCompressedInfo = `${c.width}×${c.height} · ${c.kb} KB`;
    stage.innerHTML = `
      <div class="g" style="text-align:center;padding:14px">
        <img src="${scanPreviewUrl}" alt="Meal preview" style="width:100%;max-height:200px;object-fit:cover;border-radius:14px;margin-bottom:10px">
        <div style="font-weight:700">✨ Analyzing plate with AI…</div>
        <small>Detecting dishes, katoris, rotis &amp; macros (${esc(scanCompressedInfo)})</small>
        <div class="bar" style="margin-top:10px"><i style="width:72%"></i></div>
      </div>`;

    const res = await fetch('/member/scan-food', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: JSON.stringify({ image: c.base64, mimeType: c.mimeType })
    });
    const data = await res.json();
    if (!res.ok) {
      if (typeof data.scansRemaining === 'number') {
        GYM.scanQuota = { used: data.scansUsed ?? 3, remaining: data.scansRemaining, limit: data.dailyLimit ?? 3 };
      }
      throw new Error(data.message || `Scan failed (${res.status}).`);
    }
    if (typeof data.scansRemaining === 'number') {
      GYM.scanQuota = { used: data.scansUsed, remaining: data.scansRemaining, limit: data.dailyLimit ?? 3 };
    }

    scanItems = (data.items || []).map(it => ({
      ...it,
      base_g: Math.max(1, +it.estimated_grams || 100),
      base_cal: +it.calories || 0,
      base_p: +it.protein_g || 0,
      base_c: +it.carbs_g || 0,
      base_f: +it.fat_g || 0,
      base_fib: +it.fiber_g || 0,
    }));
    renderScanReview();
  } catch (err) {
    stage.innerHTML = `
      <div class="g" style="border-color:#fca5a5;background:#fef2f2;color:#991b1b">
        <b>Scan couldn't complete</b>
        <p style="font-size:13px;margin-top:4px">${esc(err.message)}</p>
      </div>
      <div class="row">
        <button type="button" class="p" data-a="scanPickCam" style="flex:1">Try Again (Camera)</button>
        <button type="button" data-a="scanPickFile" style="flex:1">Upload Another</button>
      </div>`;
  }
}

function scanTotals() {
  return {
    kcal: R(sum(scanItems, x => +x.calories || 0)),
    p: +sum(scanItems, x => +x.protein_g || 0).toFixed(1),
    c: +sum(scanItems, x => +x.carbs_g || 0).toFixed(1),
    f: +sum(scanItems, x => +x.fat_g || 0).toFixed(1),
    fib: +sum(scanItems, x => +x.fiber_g || 0).toFixed(1),
  };
}

function renderScanReview() {
  const stage = $('#scan-stage');
  if (!stage) return;
  const tot = scanTotals();
  const mealOpts = MEALS.map(m => `<option value="${m}" ${m === mealNow() ? 'selected' : ''}>${m}</option>`).join('');
  stage.innerHTML = `
    ${scanPreviewUrl ? `<div style="position:relative;margin-bottom:8px"><img src="${scanPreviewUrl}" style="width:100%;height:140px;object-fit:contain;background:#fff;border-radius:14px;border:1px solid var(--line);padding:4px"><span class="chip lime" style="position:absolute;bottom:8px;right:8px">${tot.kcal} kcal</span></div>` : ''}
    ${macroDonutSvg(tot.p, tot.c, tot.f, tot.fib)}
    <div class="row" style="margin:6px 0 10px">
      <small><b>${tot.kcal} kcal</b> total</small>
      <select id="scan-meal" style="width:auto;min-height:38px;padding:4px 10px">${mealOpts}</select>
    </div>
    <div id="scan-items-list">
      ${scanItems.length ? scanItems.map((it, i) => `
        <div class="g" style="padding:12px;margin-bottom:8px">
          <div class="row" style="margin:0 0 6px;flex-wrap:nowrap">
            <input type="text" data-scan-name="${i}" value="${esc(it.name)}" style="min-height:36px;padding:5px 10px;font-weight:700;font-size:14px">
            <button type="button" data-a="scanRemoveItem" data-i="${i}" style="min-height:36px;padding:4px 10px;color:#b91c1c;flex-shrink:0">×</button>
          </div>
          <div class="row" style="margin:0">
            <div style="flex:1">
              <small>${esc(it.portion_label || 'Custom serving')}</small><br>
              <small id="scan-m-${i}"><b>${R(it.calories)} kcal</b> · P ${it.protein_g}g · C ${it.carbs_g}g · F ${it.fat_g}g · Fib ${it.fiber_g}g</small>
            </div>
            <label style="width:94px;margin:0;text-align:right;font-size:11px">Grams
              <input type="number" min="1" max="5000" step="1" data-scan-g="${i}" value="${R(it.estimated_grams)}" style="min-height:36px;padding:4px 8px;text-align:center;font-weight:700">
            </label>
          </div>
        </div>`).join('') : '<div class="g" style="text-align:center"><small>No dishes detected. Tap "+ Add Missing Item" below or try another photo.</small></div>'}
    </div>
    <div class="row">
      <button type="button" data-a="scanAddBlank" style="flex:1">+ Add Missing Item</button>
      <button type="button" data-a="scanLogMeal" class="p" style="flex:1">Log Meal ✓</button>
    </div>`;

  stage.querySelectorAll('[data-scan-name]').forEach(inp => {
    inp.oninput = e => { scanItems[+e.target.dataset.scanName].name = e.target.value; };
  });
  stage.querySelectorAll('[data-scan-g]').forEach(inp => {
    inp.oninput = e => {
      const i = +e.target.dataset.scanG;
      const g = Math.max(1, +e.target.value || 1);
      const it = scanItems[i];
      const ratio = g / (it.base_g || 1);
      it.estimated_grams = g;
      it.calories = +(it.base_cal * ratio).toFixed(1);
      it.protein_g = +(it.base_p * ratio).toFixed(1);
      it.carbs_g = +(it.base_c * ratio).toFixed(1);
      it.fat_g = +(it.base_f * ratio).toFixed(1);
      it.fiber_g = +(it.base_fib * ratio).toFixed(1);
      const m = $(`#scan-m-${i}`);
      if (m) m.innerHTML = `<b>${R(it.calories)} kcal</b> · P ${it.protein_g}g · C ${it.carbs_g}g · F ${it.fat_g}g · Fib ${it.fiber_g}g`;
      const t = scanTotals();
      const box = stage.querySelector('.donut-row');
      if (box) box.outerHTML = macroDonutSvg(t.p, t.c, t.f, t.fib);
    };
  });
}

let psState = { product: null, variantLabel: '', unitPrice: 0, step: 'view', paymentMethod: 'pay_at_gym', busy: false, lastOrder: null, lastUpiLink: null };
const psTypeLabel = t => ({ 'ready-to-sell': 'In Stock', 'prebooking': 'Prebooking', 'pt-package': 'PT Package' }[t] || t);

function openProductSheet(id) {
  const p = (GYM.products || []).find(x => String(x.id) === String(id));
  if (!p) return;
  const g = GYM.gym || {};
  const vars = Array.isArray(p.variants) ? p.variants : [];
  psState = {
    product: p,
    variantLabel: vars[0]?.size || '',
    unitPrice: vars.length ? +vars[0].price : +p.price,
    step: 'view',
    paymentMethod: g.upiId ? 'upi' : 'pay_at_gym',
    busy: false,
    lastOrder: null,
    lastUpiLink: null,
  };
  renderProductSheetView();
  const dlg = $('#pSheet');
  if (!dlg.open) dlg.showModal();
}

function renderProductSheetView() {
  const dlg = $('#pSheet');
  const p = psState.product;
  const g = GYM.gym || {};
  if (!dlg || !p) return;

  const subtotal = +psState.unitPrice;
  const offer = Math.max(0, +(g.onlineDiscountFlat || 0));
  const upiDiscount = g.upiId ? Math.min(subtotal, offer) : 0;
  const payable = psState.paymentMethod === 'upi' ? Math.max(0, +(subtotal - upiDiscount).toFixed(2)) : subtotal;
  const out = p.type === 'ready-to-sell' && (+p.quantity || 0) <= 0;
  const vars = Array.isArray(p.variants) ? p.variants : [];

  if (psState.step === 'view') {
    dlg.innerHTML = `
      <div class="ps-handle"></div>
      <div class="ps-head">
        <b>Quick View</b>
        <button type="button" class="ps-close" data-a="psClose" aria-label="Close">×</button>
      </div>
      <div class="ps-body">
        <div class="ps-hero">${p.imageUrl ? `<img src="${esc(p.imageUrl)}" alt="${esc(p.name)}">` : `<div style="font-size:48px">🛍️</div>`}</div>
        <div class="ps-meta">
          <span class="chip lime">${esc(psTypeLabel(p.type))}</span>
          ${p.type === 'pt-package' ? `<span class="chip info">${p.ptSessions || 0} sessions</span>` : ''}
          ${upiDiscount > 0 ? `<span class="chip ok">Pay online &amp; save ₹${R(upiDiscount)}</span>` : ''}
        </div>
        <h2 style="font-size:20px;line-height:1.2;margin:2px 0 4px">${esc(p.name)}</h2>
        <div class="ps-price">₹${R(subtotal)}</div>
        ${vars.length ? `<div style="margin-top:10px"><div class="ps-vars">${vars.map((v, i) => `<button type="button" data-a="psVar" data-i="${i}" class="${psState.variantLabel === v.size ? 'on' : ''}">${esc(v.size)} · ₹${R(v.price)}</button>`).join('')}</div></div>` : ''}
      </div>
      <div class="ps-foot">
        <div style="min-width:74px">
          <small style="display:block;font-size:11px">Price</small>
          <b style="font-size:18px;color:var(--o)">₹${R(subtotal)}</b>
        </div>
        <button type="button" class="p" data-a="psGoCheckout" style="flex:1" ${out ? 'disabled' : ''}>${out ? 'Sold Out' : 'Checkout →'}</button>
      </div>`;
    return;
  }

  if (psState.step === 'checkout') {
    const upiFinal = Math.max(0, +(subtotal - upiDiscount).toFixed(2));
    dlg.innerHTML = `
      <div class="ps-handle"></div>
      <div class="ps-head">
        <b>Select Payment</b>
        <button type="button" class="ps-close" data-a="psClose" aria-label="Close">×</button>
      </div>
      <div class="ps-body">
        <div class="ps-box" style="margin-top:0;display:flex;gap:10px;align-items:center">
          ${p.imageUrl ? `<img src="${esc(p.imageUrl)}" style="width:52px;height:52px;border-radius:12px;object-fit:contain;background:#fff;padding:4px;border:1px solid var(--line);flex-shrink:0">` : `<div style="width:52px;height:52px;border-radius:12px;background:var(--card);display:grid;place-items:center;font-size:22px;flex-shrink:0">🛍️</div>`}
          <div style="flex:1;min-width:0">
            <b style="font-size:14px;display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${esc(p.name)}</b>
            <small>Self-Pickup · ${esc(g.gymName || 'Gym Reception')}</small>
          </div>
          <b style="color:var(--o);font-size:15px">₹${R(subtotal)}</b>
        </div>

        <div style="margin-top:14px">
          ${g.upiId ? `
          <button type="button" class="ps-pay ${psState.paymentMethod === 'upi' ? 'on' : ''}" data-a="psPayMethod" data-v="upi">
            <span class="ps-pay-dot"></span>
            <div style="flex:1;min-width:0">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:6px">
                <b style="font-size:14.5px">Pay Now (UPI)</b>
                <b style="color:var(--o);font-size:15px">₹${R(upiFinal)}</b>
              </div>
              <small>Opens your UPI app to pay directly</small>
              ${upiDiscount > 0 ? `<div style="margin-top:5px"><span class="chip ok">Flat ₹${R(upiDiscount)} Online Discount</span></div>` : ''}
            </div>
          </button>` : ''}

          <button type="button" class="ps-pay ${psState.paymentMethod === 'pay_at_gym' ? 'on' : ''}" data-a="psPayMethod" data-v="pay_at_gym">
            <span class="ps-pay-dot"></span>
            <div style="flex:1;min-width:0">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:6px">
                <b style="font-size:14.5px">Pay at Reception</b>
                <b style="font-size:15px">₹${R(subtotal)}</b>
              </div>
              <small>Place order now &amp; pay when picking up</small>
            </div>
          </button>
        </div>
      </div>
      <div class="ps-foot">
        <button type="button" data-a="psBackView" style="min-width:74px">← Back</button>
        <button type="button" class="p" data-a="psSubmit" style="flex:1" ${psState.busy ? 'disabled' : ''}>${psState.busy ? 'Confirming…' : `Confirm Order · ₹${R(payable)}`}</button>
      </div>`;
    return;
  }

  if (psState.step === 'done' && psState.lastOrder) {
    const o = psState.lastOrder;
    dlg.innerHTML = `
      <div class="ps-handle"></div>
      <div class="ps-head">
        <b>Pickup Code</b>
        <button type="button" class="ps-close" data-a="psClose" aria-label="Close">×</button>
      </div>
      <div class="ps-body" style="text-align:center">
        <div style="width:54px;height:54px;border-radius:16px;background:#dcfce7;color:#166534;display:grid;place-items:center;font-size:26px;margin:4px auto 10px">✓</div>
        <h2 style="font-size:20px;margin-bottom:4px">Order Confirmed!</h2>
        <small>Show this code at <b>${esc(g.gymName || 'your gym')}</b> reception to pick up.</small>
        <div class="ps-box" style="margin:14px 0">
          <small style="text-transform:uppercase;letter-spacing:.08em;font-weight:700">Your Pickup Code</small>
          <div style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:30px;font-weight:800;letter-spacing:.08em;color:var(--o);margin:6px 0">${esc(o.orderCode)}</div>
          ${btn('copyCode', 'Copy Code', `data-v="${esc(o.orderCode)}" style="min-height:36px;padding:6px 14px;font-size:12px"`)}
        </div>
        <div class="ps-box" style="text-align:left;font-size:13px">
          <div class="row" style="margin:2px 0"><span>Item</span><b>${esc(o.productName)}${o.variantLabel ? ' (' + esc(o.variantLabel) + ')' : ''}</b></div>
          ${o.discountAmount > 0 ? `<div class="row" style="margin:2px 0"><span>Online Discount</span><b style="color:#047857">− ₹${R(o.discountAmount)}</b></div>` : ''}
          <div class="row" style="margin:2px 0"><span>Total</span><b style="color:var(--o)">₹${R(o.totalAmount)}</b></div>
          <div class="row" style="margin:2px 0"><span>Payment</span><b>${o.paymentMethod === 'upi' ? 'Pay Now (UPI)' : 'Pay at Reception'}</b></div>
        </div>
        ${o.paymentMethod === 'upi' && psState.lastUpiLink ? `<a href="${psState.lastUpiLink}" class="p" style="display:flex;align-items:center;justify-content:center;text-decoration:none;border-radius:14px;min-height:44px;font-weight:700;margin-top:12px">Retry UPI Payment · ₹${R(o.totalAmount)}</a>` : ''}
      </div>
      <div class="ps-foot">
        <button type="button" class="p" data-a="psClose" style="width:100%">Done</button>
      </div>`;
  }
}

async function submitPickupOrder() {
  if (psState.busy || !psState.product) return;
  psState.busy = true;
  renderProductSheetView();
  try {
    const res = await fetch('/member/orders', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: JSON.stringify({
        product_id: +psState.product.id,
        quantity: 1,
        variant_label: psState.variantLabel || null,
        payment_method: psState.paymentMethod,
      })
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Could not place order.');
    if (data.context) GYM = { ...GYM, ...data.context };
    psState.lastOrder = data.order;
    psState.lastUpiLink = data.upiLink || null;
    psState.step = 'done';
    psState.busy = false;
    renderProductSheetView();
    render();

    // App-style notification on pickup order confirmation
    sendAppNotification('Pickup Order Confirmed!', `${data.order.productName} · Code: ${data.order.orderCode}`, '/member');

    // Auto-redirect to UPI app on mobile if Pay Now was chosen; when user returns, Pickup Code is already on screen!
    if (psState.paymentMethod === 'upi' && data.upiLink) {
      setTimeout(() => { window.location.href = data.upiLink; }, 120);
    } else {
      toast(data.message || 'Order placed!');
    }
  } catch (err) {
    psState.busy = false;
    renderProductSheetView();
    toast(err.message);
  }
}

$('#pSheet')?.addEventListener('click', e => { if (e.target === e.currentTarget) e.currentTarget.close(); });

// Swipe-down-to-close gesture on #dlg popup
(function(){
  const d = $('#dlg');
  if (!d) return;
  let sy = 0, dy = 0, dragging = false;
  d.addEventListener('touchstart', e => {
    if (d.scrollTop <= 0) { sy = e.touches[0].clientY; dy = 0; dragging = true; }
  }, { passive: true });
  d.addEventListener('touchmove', e => {
    if (!dragging) return;
    dy = e.touches[0].clientY - sy;
    if (dy > 0) {
      d.style.transition = 'none';
      d.style.transform = `translateY(${dy}px)`;
    }
  }, { passive: true });
  d.addEventListener('touchend', () => {
    if (!dragging) return;
    dragging = false;
    d.style.transition = 'transform .2s ease-out';
    if (dy > 80) {
      d.style.transform = 'translateY(100%)';
      setTimeout(() => { d.close(); d.style.transform = ''; d.style.transition = ''; }, 180);
    } else {
      d.style.transform = '';
      setTimeout(() => { d.style.transition = ''; }, 200);
    }
  });
})();

// App-style Notifications Helper (works in Chrome PWA & Android Web-to-APK wrappers)
async function sendAppNotification(title, body, url = '/member') {
  try {
    if (typeof Notification === 'undefined' || Notification.permission !== 'granted') return;
    const reg = ('serviceWorker' in navigator) ? await navigator.serviceWorker.getRegistration() : null;
    if (reg && reg.showNotification) {
      await reg.showNotification(title, {
        body,
        icon: '/icon.svg',
        badge: '/icon.svg',
        vibrate: [200, 100, 200],
        data: { url },
      });
    } else {
      new Notification(title, { body, icon: '/icon.svg' });
    }
  } catch {}
}

document.addEventListener('click', async e => { const b = e.target.closest('[data-a]'); if (!b) return; try { await A[b.dataset.a](b.dataset); } catch (x) { toast('Error: ' + x.message); } });
document.addEventListener('input', e => {
  const k = e.target.dataset.w; if (k && W) W[k] = e.target.value;
  if (e.target.hasAttribute('data-eco-budget') && window.BM_ECO) { window.BM_ECO.dietBudget = +e.target.value; const lbl = e.target.previousElementSibling; if (lbl) lbl.innerHTML = `Weekly Budget: <b>₹${window.BM_ECO.dietBudget}</b>`; }
});
document.addEventListener('change', async e => {
  const f = e.target;
  if (f.id === 'pp' && f.files[0]) {
    const im = await createImageBitmap(f.files[0]), k = Math.min(1, 640 / Math.max(im.width, im.height)), c = document.createElement('canvas'); c.width = im.width * k; c.height = im.height * k; c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
    await put('progressPhotos', { id: uid(), date: day(), img: c.toDataURL('image/jpeg', .72) }); A.photos(); return;
  }
  const d = f.dataset; if (!d.f) return;
  const a = active(), v = Math.max(0, +f.value || 0); a.ex[d.i].sets[d.j][d.f] = v; f.value = v;
  try { await put('workoutSessions', a); } catch { toast('Could not save set'); }
});
setInterval(() => { const e = $('#sw'); if (e && swStart) { const s = (Date.now() - swStart) / 1000; e.textContent = `${Math.floor(s / 60)}:${(s % 60).toFixed(1).padStart(4, '0')}`; } }, 100);
setInterval(() => { if (!restEnd) return; const left = Math.ceil((restEnd - Date.now()) / 1000), el = $('#rest'); if (left > 0) { el.hidden = false; el.textContent = `Rest ${left}s · skip`; } else { A.stopRest(); if (audio) { const o = audio.createOscillator(); o.connect(audio.destination); o.start(); o.stop(audio.currentTime + .4); } navigator.vibrate?.(300); } }, 250);

if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {});
const open = indexedDB.open(DB_NAME, 1);
open.onupgradeneeded = () => STORES.forEach(s => open.result.objectStoreNames.contains(s) || open.result.createObjectStore(s, { keyPath: 'id' }));
open.onsuccess = async () => { db = open.result; try { await load(); render(); } catch (x) { $('#app').textContent = 'Could not load data: ' + x.message; } };
open.onerror = () => { $('#app').textContent = 'Storage unavailable on this device.'; };
</script>
</body>
</html>

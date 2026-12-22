/* BodyMaxxing Shared Exercise Demo Player (Crisp 180x180 Studio GIF + Motion Fallback + Thumbnails) */
(function () {
  const CSS = `
  .bm-demo{position:relative;width:100%;min-height:232px;padding:34px 16px 38px;border-radius:20px;overflow:hidden;background:linear-gradient(155deg,#f5faff,#dceeff);border:1px solid #c5dff7;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px}
  body.dark .bm-demo{background:linear-gradient(155deg,#132a44,#0b1d33);border-color:#24486b}
  .bm-demo .bm-studio{width:180px;height:180px;border-radius:18px;background:#ffffff;border:1px solid rgba(15,31,51,.08);box-shadow:0 8px 22px rgba(11,92,173,.12);display:grid;place-items:center;overflow:hidden;flex-shrink:0}
  .bm-demo .bm-studio img{width:180px;height:180px;object-fit:contain;display:block}
  .bm-demo .bm-studio video{width:100%;height:100%;object-fit:cover;display:block}
  .bm-demo .bm-svg{width:200px;height:156px;display:block}
  .bm-demo .bm-tag{position:absolute;top:10px;left:10px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;background:#0f1f33dd;color:#fff;padding:4px 9px;border-radius:99px}
  .bm-demo .bm-muscle{position:absolute;top:10px;right:10px;font-size:10px;font-weight:800;background:#e8590c;color:#fff;padding:4px 9px;border-radius:99px}
  .bm-demo .bm-tempo{position:absolute;bottom:10px;left:10px;font-size:10px;font-weight:700;background:#ffffffeb;color:#0f1f33;padding:3px 9px;border-radius:99px;border:1px solid rgba(15,31,51,.08)}
  .bm-demo .bm-credit{position:absolute;bottom:10px;right:10px;font-size:9px;font-weight:600;color:#47596f;background:#ffffffeb;padding:3px 8px;border-radius:99px;text-decoration:none;border:1px solid rgba(15,31,51,.08)}
  .bm-demo .bm-credit:hover{color:#0f1f33}
  .bm-thumb{width:54px;height:54px;border-radius:14px;background:#fff;border:1px solid var(--line,#d5e6f7);display:grid;place-items:center;overflow:hidden;flex-shrink:0;box-shadow:0 2px 8px rgba(11,92,173,.08)}
  .bm-thumb img{width:54px;height:54px;object-fit:contain;display:block}
  .bm-thumb span{font-size:20px}
  .bm-fig{stroke:#0f1f33;stroke-width:7;stroke-linecap:round;stroke-linejoin:round;fill:none}
  .bm-wt{fill:#e8590c;stroke:#0f1f33;stroke-width:2}
  .bm-bar{stroke:#1f6bff;stroke-width:5;stroke-linecap:round}
  .bm-glow{fill:#e8590c;opacity:.32;animation:bm-pulse 1.8s ease-in-out infinite}
  @keyframes bm-pulse{0%,100%{opacity:.22;transform:scale(.92)}50%{opacity:.5;transform:scale(1.1)}}
  @keyframes bm-bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-22px)}}
  @keyframes bm-squat{0%,100%{transform:translateY(0)}50%{transform:translateY(26px)}}
  @keyframes bm-row{0%,100%{transform:translateX(0)}50%{transform:translateX(-24px)}}
  @keyframes bm-pull{0%,100%{transform:translateY(-24px)}50%{transform:translateY(22px)}}
  @keyframes bm-curl{0%,100%{transform:rotate(0deg)}50%{transform:rotate(-88deg)}}
  @keyframes bm-ext{0%,100%{transform:rotate(-80deg)}50%{transform:rotate(8deg)}}
  @keyframes bm-raise-l{0%,100%{transform:rotate(0deg)}50%{transform:rotate(76deg)}}
  @keyframes bm-raise-r{0%,100%{transform:rotate(0deg)}50%{transform:rotate(-76deg)}}
  @keyframes bm-swing{0%,100%{transform:rotate(-18deg)}50%{transform:rotate(26deg)}}
  @keyframes bm-push{0%,100%{transform:translateY(0)}50%{transform:translateY(18px)}}
  @keyframes bm-cardio{0%,100%{transform:rotate(-20deg)}50%{transform:rotate(20deg)}}
  @keyframes bm-shrug{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
  @keyframes bm-calf{0%,100%{transform:translateY(0)}50%{transform:translateY(-16px)}}
  @keyframes bm-core{0%,100%{transform:rotate(0deg)}50%{transform:rotate(-28deg)}}
  .a-bob{animation:bm-bob 1.9s ease-in-out infinite}.a-squat{animation:bm-squat 2.1s ease-in-out infinite}
  .a-row{animation:bm-row 1.8s ease-in-out infinite}.a-pull{animation:bm-pull 2s ease-in-out infinite}
  .a-curl{transform-origin:112px 92px;animation:bm-curl 1.8s ease-in-out infinite}.a-ext{transform-origin:112px 72px;animation:bm-ext 1.8s ease-in-out infinite}
  .a-rl{transform-origin:84px 76px;animation:bm-raise-l 2s ease-in-out infinite}.a-rr{transform-origin:116px 76px;animation:bm-raise-r 2s ease-in-out infinite}
  .a-hinge{transform-origin:100px 118px;animation:bm-swing 2.1s ease-in-out infinite}.a-push{animation:bm-push 1.7s ease-in-out infinite}
  .a-run-a{transform-origin:100px 110px;animation:bm-cardio .85s ease-in-out infinite}.a-run-b{transform-origin:100px 110px;animation:bm-cardio .85s ease-in-out infinite reverse}
  .a-shrug{animation:bm-shrug 1.7s ease-in-out infinite}.a-calf{animation:bm-calf 1.6s ease-in-out infinite}.a-core{transform-origin:100px 128px;animation:bm-core 2s ease-in-out infinite}
  `;

  function injectStyle() {
    if (document.getElementById('bm-demo-style')) return;
    const s = document.createElement('style');
    s.id = 'bm-demo-style';
    s.textContent = CSS;
    document.head.appendChild(s);
  }

  function svgFor(pattern) {
    const floor = '<line x1="20" y1="142" x2="180" y2="142" stroke="#94b8da" stroke-width="3" stroke-linecap="round"/>';
    switch (pattern) {
      case 'press':
      case 'incline_press':
        return `${floor}<rect x="44" y="106" width="112" height="10" rx="5" fill="#47596f"/><circle class="bm-glow" cx="100" cy="86" r="24"/><circle cx="62" cy="94" r="10" fill="#f2a67c"/><line class="bm-fig" x1="72" y1="98" x2="132" y2="98"/><line class="bm-fig" x1="132" y1="98" x2="152" y2="138"/><g class="a-bob"><line class="bm-fig" x1="88" y1="96" x2="88" y2="62"/><line class="bm-bar" x1="48" y1="60" x2="128" y2="60"/><rect class="bm-wt" x="42" y="46" width="10" height="28" rx="3"/><rect class="bm-wt" x="124" y="46" width="10" height="28" rx="3"/></g>`;
      case 'pull':
        return `<line class="bm-bar" x1="42" y1="24" x2="158" y2="24"/><rect class="bm-wt" x="34" y="16" width="12" height="16" rx="3"/><rect class="bm-wt" x="154" y="16" width="12" height="16" rx="3"/><g class="a-pull"><circle class="bm-glow" cx="100" cy="74" r="24"/><circle cx="100" cy="52" r="10" fill="#f2a67c"/><line class="bm-fig" x1="100" y1="64" x2="100" y2="106"/><line class="bm-fig" x1="82" y1="68" x2="68" y2="30"/><line class="bm-fig" x1="118" y1="68" x2="132" y2="30"/><line class="bm-fig" x1="100" y1="106" x2="90" y2="132"/><line class="bm-fig" x1="100" y1="106" x2="110" y2="132"/></g>`;
      case 'squat':
      case 'lunge':
        return `${floor}<g class="a-squat"><circle class="bm-glow" cx="100" cy="96" r="28"/><line class="bm-bar" x1="56" y1="54" x2="144" y2="54"/><rect class="bm-wt" x="48" y="42" width="10" height="24" rx="3"/><rect class="bm-wt" x="142" y="42" width="10" height="24" rx="3"/><circle cx="100" cy="40" r="10" fill="#f2a67c"/><line class="bm-fig" x1="100" y1="52" x2="100" y2="92"/><line class="bm-fig" x1="100" y1="92" x2="80" y2="114"/><line class="bm-fig" x1="100" y1="92" x2="120" y2="114"/></g><line class="bm-fig" x1="80" y1="118" x2="84" y2="140"/><line class="bm-fig" x1="120" y1="118" x2="116" y2="140"/>`;
      case 'curl':
        return `${floor}<circle class="bm-glow" cx="114" cy="92" r="20"/><circle cx="96" cy="48" r="11" fill="#f2a67c"/><line class="bm-fig" x1="96" y1="60" x2="96" y2="108"/><line class="bm-fig" x1="96" y1="108" x2="86" y2="140"/><line class="bm-fig" x1="96" y1="108" x2="108" y2="140"/><line class="bm-fig" x1="96" y1="68" x2="112" y2="92"/><g class="a-curl"><line class="bm-fig" x1="112" y1="92" x2="138" y2="92"/><circle class="bm-wt" cx="144" cy="92" r="8"/></g>`;
      default:
        return `${floor}<circle class="bm-glow" cx="100" cy="88" r="26"/><g class="a-hinge"><circle cx="100" cy="52" r="11" fill="#f2a67c"/><line class="bm-fig" x1="100" y1="64" x2="100" y2="112"/></g><line class="bm-fig" x1="100" y1="112" x2="80" y2="140"/><line class="bm-fig" x1="100" y1="112" x2="120" y2="140"/>`;
    }
  }

  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

  window.renderBmThumb = function (ex) {
    injectStyle();
    const url = ex?.thumbUrl || ex?.thumb_url || ex?.gifUrl || ex?.gif_url || '';
    if (url && !/\.(mp4|webm)(\?.*)?$/i.test(url)) {
      return `<div class="bm-thumb"><img src="${esc(url)}" alt="${esc(ex?.name || '')}" loading="lazy" decoding="async"></div>`;
    }
    return `<div class="bm-thumb"><span>🏋️</span></div>`;
  };

  window.renderBmDemo = function (ex) {
    injectStyle();
    const url = ex?.gifUrl || ex?.gif_url || '';
    const pattern = ex?.movementPattern || ex?.movement_pattern || 'press';
    const muscle = ex?.muscleGroup || ex?.muscle_group || '';
    const tempo = ex?.tempo || '2-1-2-0';
    const isLocalDataset = url.includes('/exercise-media/');
    let media;
    if (url && /\.(mp4|webm)(\?.*)?$/i.test(url)) {
      media = `<div class="bm-studio"><video src="${esc(url)}" autoplay loop muted playsinline></video></div>`;
    } else if (url) {
      media = `<div class="bm-studio"><img src="${esc(url)}" alt="${esc(ex.name)} demo" loading="lazy"></div>`;
    } else {
      media = `<svg class="bm-svg" viewBox="0 0 200 156" aria-label="${esc(ex.name)} animated demo">${svgFor(pattern)}</svg>`;
    }
    const badge = url ? 'HD Form GIF' : 'Motion Demo';
    const credit = isLocalDataset ? `<a class="bm-credit" href="https://gymvisual.com/" target="_blank" rel="noopener">© Gym visual</a>` : '';
    return `<div class="bm-demo">${media}<span class="bm-tag">${badge}</span>${muscle ? `<span class="bm-muscle">${esc(muscle)}</span>` : ''}${tempo ? `<span class="bm-tempo">Tempo ${esc(tempo)}</span>` : ''}${credit}</div>`;
  };
})();

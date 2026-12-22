/* BodyMaxxing Shared Exercise Demo Player (Real GIF/Video OR Animated Biomechanical SVG Loop) */
(function () {
  const CSS = `
  .bm-demo{position:relative;width:100%;aspect-ratio:4/3;border-radius:18px;overflow:hidden;background:linear-gradient(155deg,#e8f4ff,#cfe8ff);border:1px solid #b9dcfa;display:grid;place-items:center}
  body.dark .bm-demo{background:linear-gradient(155deg,#122943,#0b1d33);border-color:#24486b}
  .bm-demo img,.bm-demo video{width:100%;height:100%;object-fit:cover;display:block}
  .bm-demo svg{width:100%;height:100%;display:block}
  .bm-demo .bm-tag{position:absolute;top:10px;left:10px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;background:#0f1f33cc;color:#fff;padding:4px 9px;border-radius:99px}
  .bm-demo .bm-muscle{position:absolute;bottom:10px;right:10px;font-size:11px;font-weight:700;background:#e8590c;color:#fff;padding:4px 10px;border-radius:99px}
  .bm-demo .bm-tempo{position:absolute;bottom:10px;left:10px;font-size:10px;font-weight:700;background:#ffffffd9;color:#0f1f33;padding:4px 9px;border-radius:99px}
  .bm-fig{stroke:#0f1f33;stroke-width:7;stroke-linecap:round;stroke-linejoin:round;fill:none}
  body.dark .bm-fig{stroke:#eef6ff}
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
  .a-bob{animation:bm-bob 1.9s ease-in-out infinite}
  .a-squat{animation:bm-squat 2.1s ease-in-out infinite}
  .a-row{animation:bm-row 1.8s ease-in-out infinite}
  .a-pull{animation:bm-pull 2s ease-in-out infinite}
  .a-curl{transform-origin:112px 92px;animation:bm-curl 1.8s ease-in-out infinite}
  .a-ext{transform-origin:112px 72px;animation:bm-ext 1.8s ease-in-out infinite}
  .a-rl{transform-origin:84px 76px;animation:bm-raise-l 2s ease-in-out infinite}
  .a-rr{transform-origin:116px 76px;animation:bm-raise-r 2s ease-in-out infinite}
  .a-hinge{transform-origin:100px 118px;animation:bm-swing 2.1s ease-in-out infinite}
  .a-push{animation:bm-push 1.7s ease-in-out infinite}
  .a-run-a{transform-origin:100px 110px;animation:bm-cardio .85s ease-in-out infinite}
  .a-run-b{transform-origin:100px 110px;animation:bm-cardio .85s ease-in-out infinite reverse}
  .a-shrug{animation:bm-shrug 1.7s ease-in-out infinite}
  .a-calf{animation:bm-calf 1.6s ease-in-out infinite}
  .a-core{transform-origin:100px 128px;animation:bm-core 2s ease-in-out infinite}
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
        return `${floor}<rect x="44" y="106" width="112" height="10" rx="5" fill="#47596f"/><circle class="bm-glow" cx="100" cy="86" r="24"/>
          <circle cx="62" cy="94" r="10" fill="#f2a67c"/><line class="bm-fig" x1="72" y1="98" x2="132" y2="98"/>
          <line class="bm-fig" x1="132" y1="98" x2="152" y2="138"/>
          <g class="a-bob"><line class="bm-fig" x1="88" y1="96" x2="88" y2="62"/><line class="bm-bar" x1="48" y1="60" x2="128" y2="60"/>
          <rect class="bm-wt" x="42" y="46" width="10" height="28" rx="3"/><rect class="bm-wt" x="124" y="46" width="10" height="28" rx="3"/></g>`;
      case 'fly':
        return `${floor}<circle class="bm-glow" cx="100" cy="82" r="26"/><circle cx="100" cy="52" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="64" x2="100" y2="112"/><line class="bm-fig" x1="100" y1="112" x2="84" y2="140"/><line class="bm-fig" x1="100" y1="112" x2="116" y2="140"/>
          <g class="a-rl"><line class="bm-fig" x1="84" y1="76" x2="54" y2="76"/><circle class="bm-wt" cx="48" cy="76" r="7"/></g>
          <g class="a-rr"><line class="bm-fig" x1="116" y1="76" x2="146" y2="76"/><circle class="bm-wt" cx="152" cy="76" r="7"/></g>`;
      case 'pushup':
        return `${floor}<circle class="bm-glow" cx="104" cy="112" r="24"/>
          <g class="a-push"><circle cx="144" cy="96" r="10" fill="#f2a67c"/><line class="bm-fig" x1="48" y1="130" x2="136" y2="104"/>
          <line class="bm-fig" x1="132" y1="106" x2="134" y2="138"/></g>`;
      case 'dip':
        return `${floor}<line stroke="#47596f" stroke-width="5" x1="68" y1="100" x2="68" y2="140"/><line stroke="#47596f" stroke-width="5" x1="132" y1="100" x2="132" y2="140"/>
          <g class="a-squat"><circle class="bm-glow" cx="100" cy="82" r="22"/><circle cx="100" cy="48" r="10" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="60" x2="100" y2="102"/><line class="bm-fig" x1="100" y1="102" x2="94" y2="124"/>
          <line class="bm-fig" x1="86" y1="68" x2="72" y2="96"/><line class="bm-fig" x1="114" y1="68" x2="128" y2="96"/></g>`;
      case 'pull':
        return `<line class="bm-bar" x1="42" y1="24" x2="158" y2="24"/><rect class="bm-wt" x="34" y="16" width="12" height="16" rx="3"/><rect class="bm-wt" x="154" y="16" width="12" height="16" rx="3"/>
          <g class="a-pull"><circle class="bm-glow" cx="100" cy="74" r="24"/><circle cx="100" cy="52" r="10" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="64" x2="100" y2="106"/><line class="bm-fig" x1="82" y1="68" x2="68" y2="30"/><line class="bm-fig" x1="118" y1="68" x2="132" y2="30"/>
          <line class="bm-fig" x1="100" y1="106" x2="90" y2="132"/><line class="bm-fig" x1="100" y1="106" x2="110" y2="132"/></g>`;
      case 'row':
        return `${floor}<circle class="bm-glow" cx="104" cy="88" r="24"/><circle cx="122" cy="64" r="10" fill="#f2a67c"/>
          <line class="bm-fig" x1="114" y1="74" x2="82" y2="104"/><line class="bm-fig" x1="82" y1="104" x2="76" y2="140"/><line class="bm-fig" x1="82" y1="104" x2="104" y2="140"/>
          <g class="a-row"><line class="bm-fig" x1="106" y1="84" x2="138" y2="102"/><circle class="bm-wt" cx="144" cy="105" r="8"/></g>`;
      case 'hinge':
        return `${floor}<circle class="bm-glow" cx="98" cy="108" r="26"/>
          <line class="bm-fig" x1="94" y1="114" x2="88" y2="140"/><line class="bm-fig" x1="104" y1="114" x2="110" y2="140"/>
          <g class="a-hinge"><line class="bm-fig" x1="100" y1="112" x2="100" y2="66"/><circle cx="100" cy="54" r="10" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="72" x2="122" y2="110"/><circle class="bm-wt" cx="126" cy="116" r="10"/></g>`;
      case 'squat':
      case 'lunge':
        return `${floor}<g class="a-squat"><circle class="bm-glow" cx="100" cy="96" r="28"/>
          <line class="bm-bar" x1="56" y1="54" x2="144" y2="54"/><rect class="bm-wt" x="48" y="42" width="10" height="24" rx="3"/><rect class="bm-wt" x="142" y="42" width="10" height="24" rx="3"/>
          <circle cx="100" cy="40" r="10" fill="#f2a67c"/><line class="bm-fig" x1="100" y1="52" x2="100" y2="92"/>
          <line class="bm-fig" x1="100" y1="92" x2="80" y2="114"/><line class="bm-fig" x1="100" y1="92" x2="120" y2="114"/></g>
          <line class="bm-fig" x1="80" y1="118" x2="84" y2="140"/><line class="bm-fig" x1="120" y1="118" x2="116" y2="140"/>`;
      case 'curl':
        return `${floor}<circle class="bm-glow" cx="114" cy="92" r="20"/><circle cx="96" cy="48" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="96" y1="60" x2="96" y2="108"/><line class="bm-fig" x1="96" y1="108" x2="86" y2="140"/><line class="bm-fig" x1="96" y1="108" x2="108" y2="140"/>
          <line class="bm-fig" x1="96" y1="68" x2="112" y2="92"/>
          <g class="a-curl"><line class="bm-fig" x1="112" y1="92" x2="138" y2="92"/><circle class="bm-wt" cx="144" cy="92" r="8"/></g>`;
      case 'extension':
        return `${floor}<circle class="bm-glow" cx="118" cy="84" r="22"/><circle cx="96" cy="48" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="96" y1="60" x2="96" y2="108"/><line class="bm-fig" x1="96" y1="108" x2="86" y2="140"/><line class="bm-fig" x1="96" y1="108" x2="108" y2="140"/>
          <line class="bm-fig" x1="96" y1="68" x2="112" y2="72"/>
          <g class="a-ext"><line class="bm-fig" x1="112" y1="72" x2="142" y2="72"/><circle class="bm-wt" cx="148" cy="72" r="7"/></g>`;
      case 'raise':
        return `${floor}<circle class="bm-glow" cx="100" cy="70" r="24"/><circle cx="100" cy="48" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="60" x2="100" y2="108"/><line class="bm-fig" x1="100" y1="108" x2="86" y2="140"/><line class="bm-fig" x1="100" y1="108" x2="114" y2="140"/>
          <g class="a-rl"><line class="bm-fig" x1="84" y1="76" x2="62" y2="106"/><circle class="bm-wt" cx="58" cy="110" r="6"/></g>
          <g class="a-rr"><line class="bm-fig" x1="116" y1="76" x2="138" y2="106"/><circle class="bm-wt" cx="142" cy="110" r="6"/></g>`;
      case 'shrug':
        return `${floor}<circle cx="100" cy="44" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="62" x2="100" y2="108"/><line class="bm-fig" x1="100" y1="108" x2="86" y2="140"/><line class="bm-fig" x1="100" y1="108" x2="114" y2="140"/>
          <g class="a-shrug"><circle class="bm-glow" cx="100" cy="68" r="22"/><line class="bm-fig" x1="78" y1="68" x2="122" y2="68"/>
          <line class="bm-fig" x1="78" y1="68" x2="72" y2="108"/><line class="bm-fig" x1="122" y1="68" x2="128" y2="108"/>
          <rect class="bm-wt" x="64" y="106" width="14" height="10" rx="3"/><rect class="bm-wt" x="122" y="106" width="14" height="10" rx="3"/></g>`;
      case 'calf':
        return `${floor}<g class="a-calf"><circle class="bm-glow" cx="100" cy="126" r="20"/><circle cx="100" cy="44" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="56" x2="100" y2="102"/><line class="bm-fig" x1="100" y1="102" x2="90" y2="138"/><line class="bm-fig" x1="100" y1="102" x2="110" y2="138"/></g>`;
      case 'bridge':
        return `${floor}<circle cx="52" cy="130" r="10" fill="#f2a67c"/>
          <g class="a-bob"><circle class="bm-glow" cx="104" cy="112" r="22"/><line class="bm-fig" x1="62" y1="130" x2="108" y2="114"/><line class="bm-fig" x1="108" y1="114" x2="136" y2="114"/>
          <circle class="bm-wt" cx="108" cy="100" r="10"/></g><line class="bm-fig" x1="136" y1="114" x2="144" y2="140"/>`;
      case 'core':
        return `${floor}<circle class="bm-glow" cx="104" cy="116" r="22"/>
          <g class="a-core"><line class="bm-fig" x1="64" y1="128" x2="104" y2="128"/><circle cx="54" cy="122" r="9" fill="#f2a67c"/></g>
          <line class="bm-fig" x1="104" y1="128" x2="134" y2="108"/><line class="bm-fig" x1="134" y1="108" x2="152" y2="140"/>`;
      case 'cardio':
        return `${floor}<circle class="bm-glow" cx="100" cy="86" r="26"/><circle cx="104" cy="46" r="10" fill="#f2a67c"/>
          <line class="bm-fig" x1="102" y1="58" x2="98" y2="104"/>
          <g class="a-run-a"><line class="bm-fig" x1="98" y1="104" x2="76" y2="138"/><line class="bm-fig" x1="102" y1="68" x2="128" y2="86"/></g>
          <g class="a-run-b"><line class="bm-fig" x1="98" y1="104" x2="124" y2="138"/><line class="bm-fig" x1="102" y1="68" x2="74" y2="84"/></g>`;
      default:
        return `${floor}<circle class="bm-glow" cx="100" cy="88" r="26"/><g class="a-hinge"><circle cx="100" cy="52" r="11" fill="#f2a67c"/>
          <line class="bm-fig" x1="100" y1="64" x2="100" y2="112"/></g>
          <line class="bm-fig" x1="100" y1="112" x2="80" y2="140"/><line class="bm-fig" x1="100" y1="112" x2="120" y2="140"/>`;
    }
  }

  window.renderBmDemo = function (ex) {
    injectStyle();
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
    const url = ex.gifUrl || ex.gif_url || '';
    const pattern = ex.movementPattern || ex.movement_pattern || 'press';
    const muscle = ex.muscleGroup || ex.muscle_group || '';
    const tempo = ex.tempo || '2-1-2-0';
    let media;
    if (url && /\.(mp4|webm)(\?.*)?$/i.test(url)) {
      media = `<video src="${esc(url)}" autoplay loop muted playsinline></video>`;
    } else if (url) {
      media = `<img src="${esc(url)}" alt="${esc(ex.name)} demo" loading="lazy">`;
    } else {
      media = `<svg viewBox="0 0 200 156" aria-label="${esc(ex.name)} animated demo">${svgFor(pattern)}</svg>`;
    }
    const badge = url ? 'GIF / Video Demo' : 'Motion Demo';
    return `<div class="bm-demo">${media}<span class="bm-tag">${badge}</span>${tempo ? `<span class="bm-tempo">Tempo ${esc(tempo)}</span>` : ''}${muscle ? `<span class="bm-muscle">${esc(muscle)}</span>` : ''}</div>`;
  };
})();

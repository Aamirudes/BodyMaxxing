/* BodyMaxxing Billion-Dollar Ecosystem UI Module (Pure JS + Canvas + SVG) */
(function () {
  'use strict';

  const TIERS = [
    { name: 'Bronze', min: 0, max: 180, color: '#cd7f32', grad: 'linear-gradient(135deg,#92400e,#d97706)', icon: '🥉' },
    { name: 'Silver', min: 180, max: 450, color: '#94a3b8', grad: 'linear-gradient(135deg,#475569,#94a3b8)', icon: '🥈' },
    { name: 'Gold', min: 450, max: 900, color: '#facc15', grad: 'linear-gradient(135deg,#b45309,#facc15)', icon: '🥇' },
    { name: 'Diamond', min: 900, max: 1500, color: '#38bdf8', grad: 'linear-gradient(135deg,#0284c7,#67e8f9)', icon: '💎' },
    { name: 'Beast', min: 1500, max: 3000, color: '#c6f432', grad: 'linear-gradient(135deg,#07131f,#65a30d,#c6f432)', icon: '👑' },
  ];

  const SMART_DIETS = {
    Veg: {
      meals: [
        { slot: 'Breakfast', item: '60g Oats + 250ml Milk + 1 Banana + 10 Almonds', p: 18, c: 58, f: 12, alt: 'Besan Chilla (2) + 100g Curd (+17g P)' },
        { slot: 'Lunch', item: '100g Paneer Bhurji + 2 Wheat Rotis + Dal + Salad', p: 26, c: 52, f: 19, alt: '60g Soya Chunks Curry + 2 Rotis (+32g P, half cost!)' },
        { slot: 'Snacks', item: '50g Roasted Chana + Black Coffee / Buttermilk', p: 11, c: 28, f: 4, alt: '1 Scoop Whey Isolate in Water (+27g P)' },
        { slot: 'Dinner', item: '55g Soya Chunks + 150g Cooked Rice + Veggies', p: 31, c: 48, f: 3, alt: '150g Moong Dal Khichdi + 150g Curd (+22g P)' },
      ],
      groceries: ['Rolled Oats (500g)', 'Toned Milk (3L)', 'Bananas (12)', 'Almonds (100g)', 'Fresh Paneer (700g)', 'Soya Chunks (400g)', 'Whole Wheat Atta (2kg)', 'Toor/Moong Dal (500g)', 'Curd/Dahi (1kg)', 'Roasted Chana (250g)', 'Mixed Salad Veggies'],
    },
    Eggetarian: {
      meals: [
        { slot: 'Breakfast', item: '4 Boiled Eggs (2 whole + 2 whites) + 2 Toast', p: 24, c: 28, f: 11, alt: '3-Egg Omelette + 50g Oats (+25g P)' },
        { slot: 'Lunch', item: '100g Paneer / Rajma Bowl + 2 Rotis + Curd', p: 25, c: 56, f: 16, alt: '3 Egg Bhurji + 2 Rotis (+22g P)' },
        { slot: 'Snacks', item: '2 Boiled Egg Whites + 1 Apple + Peanuts (20g)', p: 13, c: 22, f: 10, alt: 'Sprouts Chaat + Buttermilk (+10g P)' },
        { slot: 'Dinner', item: '50g Soya Chunks + 150g Rice + Greens', p: 29, c: 46, f: 3, alt: '4 Egg Whites + 1 Whole Egg Curry + 2 Rotis (+24g P)' },
      ],
      groceries: ['Eggs (30 pack)', 'Whole Wheat Bread (1)', 'Rajma / Dal (500g)', 'Paneer (400g)', 'Soya Chunks (300g)', 'Rice (1kg)', 'Peanuts (200g)', 'Apples (6)', 'Curd (1kg)', 'Onions & Tomatoes'],
    },
    'Non-Veg': {
      meals: [
        { slot: 'Breakfast', item: '3 Whole Eggs + 2 Egg Whites + 1 Banana', p: 26, c: 28, f: 15, alt: '50g Oats + 1 Scoop Whey (+31g P)' },
        { slot: 'Lunch', item: '160g Chicken Breast + 160g Rice + Dal + Salad', p: 44, c: 45, f: 6, alt: '160g Fish Fillet + 2 Rotis (+38g P)' },
        { slot: 'Snacks', item: 'Greek Yogurt / Curd (200g) + 15g Almonds', p: 14, c: 12, f: 9, alt: '50g Roasted Chana + Whey (+35g P)' },
        { slot: 'Dinner', item: '150g Chicken Tikka / Stir Fry + 2 Rotis', p: 40, c: 38, f: 7, alt: '100g Paneer + 3 Egg Whites (+29g P)' },
      ],
      groceries: ['Chicken Breast (2kg)', 'Eggs (30 pack)', 'Basmati/Brown Rice (1kg)', 'Whole Wheat Atta (1kg)', 'Greek Yogurt / Curd (1.5kg)', 'Bananas (12)', 'Almonds (100g)', 'Spinach/Broccoli/Salad', 'Ginger Garlic Paste & Spices'],
    },
    Jain: {
      meals: [
        { slot: 'Breakfast', item: '50g Oats + 250ml Milk + Seeds & Nuts', p: 16, c: 46, f: 12, alt: 'Moong Dal Chilla (2) + Curd (+18g P)' },
        { slot: 'Lunch', item: '100g Paneer + 2 Rotis + Yellow Dal + Cucumber', p: 25, c: 50, f: 18, alt: '60g Soya Chunks + 2 Rotis (+32g P)' },
        { slot: 'Snacks', item: '40g Roasted Chana + 20g Makhana + Milk', p: 15, c: 34, f: 6, alt: '1 Scoop Whey Isolate (+27g P)' },
        { slot: 'Dinner', item: 'Moong Dal Khichdi + 150g Curd + 80g Paneer', p: 27, c: 48, f: 15, alt: 'Tofu Stir Fry + 2 Rotis (+24g P)' },
      ],
      groceries: ['Fresh Paneer (1kg)', 'Tofu (400g)', 'Moong Dal (1kg)', 'Toned Milk (3L)', 'Curd (1kg)', 'Oats (500g)', 'Makhana (100g)', 'Roasted Chana (250g)', 'Cucumber & Tomatoes', 'Whole Wheat Atta (2kg)'],
    },
  };

  window.BM_ECO = {
    data: null,
    loading: false,
    subTab: 'leagues', // leagues | wars | feed | coach | trainers | dropship | health
    dietMode: 'Veg',
    dietBudget: 1800,
    swapped: {},
    checkedGroceries: {},
    coachBusy: false,
    sensorActive: false,
  };

  try {
    window.BM_ECO.checkedGroceries = JSON.parse(localStorage.getItem('bm_grocery_chk') || '{}');
  } catch {}

  const esc = s => String(s ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));

  function tierInfo(xp) {
    for (let i = TIERS.length - 1; i >= 0; i--) {
      if (xp >= TIERS[i].min) return TIERS[i];
    }
    return TIERS[0];
  }

  window.bmOverloadTip = function (exName, historyFn) {
    try {
      const prev = historyFn ? historyFn(exName)[0] : null;
      if (!prev || !prev.length) return '';
      const best = prev.reduce((a, b) => ((+b.kg || 0) > (+a.kg || 0) ? b : a), prev[0]);
      const kg = +best.kg || 0;
      const reps = +best.reps || 0;
      if (kg <= 0) return `<span class="eco-tip">⚡ Auto-Pilot: Aim for ${reps + 1} clean reps today</span>`;
      const nextKg = reps >= 10 ? +(kg + 2.5).toFixed(1) : kg;
      const msg = reps >= 10 ? `Add +2.5 kg → ${nextKg} kg` : `Push ${kg} kg × ${reps + 1} reps`;
      return `<span class="eco-tip">⚡ Next: ${msg}</span>`;
    } catch {
      return '';
    }
  };

  window.bmFetchEco = async function (rerender) {
    const E = window.BM_ECO;
    if (E.loading) return;
    E.loading = true;
    try {
      const res = await fetch('/member/ecosystem', { headers: { Accept: 'application/json' } });
      const json = await res.json();
      if (res.ok && json.ok) {
        E.data = json;
      }
    } catch {}
    E.loading = false;
    if (rerender) rerender();
  };

  window.bmRenderSmartDiet = function () {
    const E = window.BM_ECO;
    const plan = SMART_DIETS[E.dietMode] || SMART_DIETS.Veg;
    const estCost = Math.round(E.dietBudget / 7);
    const totalP = plan.meals.reduce((a, m) => a + m.p, 0);
    return `
      <div class="g eco-smart-diet">
        <div class="row" style="margin:0 0 8px">
          <div>
            <b style="font-size:16px;font-family:'Anybody',sans-serif">Smart Indian Diet Planner</b><br>
            <small>Est. ₹${estCost}/day · ~${totalP}g protein/day</small>
          </div>
          <span class="chip lime">1-Tap Swaps</span>
        </div>
        <div class="eco-pills">
          ${Object.keys(SMART_DIETS).map(k => `<button type="button" data-a="ecoDietMode" data-v="${k}" class="${E.dietMode === k ? 'p' : ''}">${k}</button>`).join('')}
        </div>
        <label style="margin:8px 0 4px;font-size:12px">Weekly Budget: <b>₹${E.dietBudget}</b></label>
        <input type="range" min="900" max="4000" step="100" value="${E.dietBudget}" data-eco-budget style="padding:0;min-height:24px;border:0;background:transparent">
        <div style="margin-top:8px;display:grid;gap:7px">
          ${plan.meals.map((m, i) => {
            const useAlt = !!E.swapped[E.dietMode + ':' + i];
            return `<div class="eco-swap-row">
              <div style="flex:1;min-width:0">
                <small style="color:var(--o);font-weight:800;font-size:10.5px;text-transform:uppercase">${m.slot}</small>
                <div style="font-size:13px;font-weight:700;line-height:1.3">${esc(useAlt ? m.alt : m.item)}</div>
                ${!useAlt ? `<small style="font-size:11px">P ${m.p}g · C ${m.c}g · F ${m.f}g</small>` : `<small style="font-size:11px;color:#059669;font-weight:700">Swapped ✓</small>`}
              </div>
              <button type="button" data-a="ecoSwapMeal" data-v="${i}" style="min-height:34px;padding:4px 10px;font-size:11px;flex-shrink:0">⇄ Swap</button>
            </div>`;
          }).join('')}
        </div>
        <div style="margin-top:12px;padding-top:10px;border-top:1px solid var(--line)">
          <div class="row" style="margin:0 0 6px"><b style="font-size:13px">Blinkit / Zepto Weekly List</b><button type="button" data-a="ecoCopyGroceries" style="min-height:30px;padding:3px 10px;font-size:11px">Copy List</button></div>
          <div class="eco-chk-grid">
            ${plan.groceries.map(g => {
              const key = E.dietMode + ':' + g;
              const on = !!E.checkedGroceries[key];
              return `<button type="button" data-a="ecoChkGroc" data-v="${esc(key)}" class="eco-chk ${on ? 'on' : ''}">${on ? '✓' : '○'} ${esc(g)}</button>`;
            }).join('')}
          </div>
        </div>
      </div>`;
  };

  window.bmRenderArena = function (GYM) {
    const E = window.BM_ECO;
    if (!E.data && !E.loading) {
      window.bmFetchEco(() => window.render?.());
    }
    const tabs = [
      ['leagues', '🏆 Leagues'],
      ['wars', '⚔️ City Wars'],
      ['feed', '📸 Feed & Story'],
      ['coach', '🤖 AI Coach'],
      ['trainers', '🏅 Trainers'],
      ['dropship', '📦 Store'],
      ['health', '⌚ Steps Sync'],
    ];
    const bar = `<div class="eco-tabs">${tabs.map(([id, lbl]) => `<button type="button" data-a="ecoTab" data-v="${id}" class="${E.subTab === id ? 'p' : ''}">${lbl}</button>`).join('')}</div>`;
    if (!E.data) {
      return bar + `<div class="g" style="text-align:center;padding:28px"><b>Loading BodyMaxxing Arena…</b></div>`;
    }
    const d = E.data;
    let body = '';

    if (E.subTab === 'leagues') {
      const L = d.league;
      const t = tierInfo(L.totalXp);
      const pct = Math.min(100, Math.round(((L.totalXp - t.min) / Math.max(1, t.max - t.min)) * 100));
      body = `
        <div class="g" style="background:${t.grad};color:#fff;border:1.5px solid rgba(255,255,255,.5)">
          <div class="row" style="margin:0">
            <div>
              <small style="color:rgba(255,255,255,.85);font-weight:800;letter-spacing:.08em;text-transform:uppercase">Weekly Retention League</small>
              <div style="font-size:28px;font-family:'Anybody',sans-serif;font-weight:900">${t.icon} ${esc(t.name)}</div>
              <small style="color:rgba(255,255,255,.9)">${L.weeklyXp} XP this week · ${L.totalXp} lifetime XP</small>
            </div>
            <div style="text-align:right">
              <div style="font-size:26px;font-weight:900">❄️ ${L.streakFreezes}</div>
              <small style="color:rgba(255,255,255,.85)">Freeze left</small>
            </div>
          </div>
          <div class="bar" style="margin-top:12px;background:rgba(255,255,255,.28)"><i style="width:${pct}%;background:#fff"></i></div>
          <div class="row" style="margin:10px 0 0">
            <small style="color:rgba(255,255,255,.9)">${Math.max(0, t.max - L.totalXp)} XP to next tier</small>
            <button type="button" data-a="ecoFreeze" style="min-height:34px;padding:4px 12px;font-size:12px;background:#fff;color:#07131f;border:0">❄️ Use Freeze</button>
          </div>
        </div>
        <div class="g">
          <h2>Weekly XP Standings</h2>
          ${(L.board || []).map(row => `
            <div class="row" style="padding:8px 10px;border-radius:14px;background:${row.isYou ? 'rgba(198,244,50,.28)' : 'var(--soft)'};margin:6px 0">
              <div style="min-width:0">
                <b>#${row.rank} ${esc(row.name)}</b> ${row.isYou ? '<span class="chip lime">You</span>' : ''}
                <br><small>${esc(row.gymName)} · 🔥 ${row.streak}d · ${esc(row.tier)}</small>
              </div>
              <b style="color:var(--o);font-size:14px">${row.weeklyXp} XP</b>
            </div>`).join('')}
        </div>`;
    }

    if (E.subTab === 'wars') {
      const maxGymScore = Math.max(1, ...(d.gymWar || []).map(g => g.score));
      body = `
        <div class="g" style="background:linear-gradient(135deg,#07131f,#0a5b8c);color:#fff">
          <div class="row" style="margin:0 0 8px"><b style="font-size:18px;font-family:'Anybody',sans-serif">⚔️ Gym vs Gym City Wars</b><span class="chip lime">Live</span></div>
          ${(d.gymWar && d.gymWar.length) ? d.gymWar.map(g => `
            <div style="margin:9px 0">
              <div class="row" style="margin:0 0 4px;font-size:13px"><b>#${g.rank} ${esc(g.gymName)}</b><span>${g.score} pts (${g.fighters})</span></div>
              <div class="bar" style="background:rgba(255,255,255,.2)"><i style="width:${Math.max(8, Math.round(g.score / maxGymScore * 100))}%;background:#c6f432"></i></div>
            </div>`).join('') : '<small style="color:#cfe9ff">Join any challenge below to put your gym on the City War leaderboard!</small>'}
        </div>
        ${(d.challenges || []).map(c => `
          <div class="g">
            <div class="row" style="margin:0 0 6px">
              <div><span class="chip">${esc(c.city)}</span> <span class="chip lime">${esc(c.prizeLabel)}</span></div>
              <small>${c.participants} joined</small>
            </div>
            <h2 style="margin:4px 0">${esc(c.title)}</h2>
            <p class="m" style="font-size:13px;margin-bottom:10px">${esc(c.description || '')}</p>
            ${c.joined ? `<div class="row" style="margin:0 0 8px"><b>Your Score: ${c.myScore}</b><button type="button" data-a="ecoChallengeLog" data-v="${esc(c.id)}" class="p" style="min-height:36px;padding:4px 14px;font-size:12px">+ Log Progress</button></div>`
              : `<button type="button" data-a="ecoChallengeJoin" data-v="${esc(c.id)}" class="p" style="width:100%">Join Challenge (+30 XP)</button>`}
            ${c.top?.length ? `<div style="margin-top:8px;padding-top:8px;border-top:1px solid var(--line)">${c.top.slice(0, 3).map(t => `<div class="row" style="margin:3px 0;font-size:12px"><span>#${t.rank} ${esc(t.name)}</span><b>${t.score}</b></div>`).join('')}</div>` : ''}
          </div>`).join('')}`;
    }

    if (E.subTab === 'feed') {
      body = `
        <div class="g" style="background:linear-gradient(135deg,#ff6a1a,#c94908);color:#fff">
          <div class="row" style="margin:0">
            <div>
              <b style="font-size:17px;font-family:'Anybody',sans-serif">✨ Viral Story Card Maker</b><br>
              <small style="color:rgba(255,255,255,.9)">Generate a 1080×1920 IG Story &amp; WhatsApp card with your live streak!</small>
            </div>
            <button type="button" data-a="ecoMakeStory" style="background:#fff;color:#07131f;border:0;min-height:40px;padding:6px 14px;font-size:12.5px">Create</button>
          </div>
        </div>
        <div class="g">
          <h2>Share Check-In / PR</h2>
          <textarea id="eco-post-txt" rows="2" placeholder="Dropped 2 kg this month / New Bench PR / Streak going strong!"></textarea>
          <div class="row" style="margin:8px 0 0">
            <select id="eco-post-tag" style="flex:1;min-height:40px;font-size:13px">
              <option>Transformation</option><option>PR</option><option>Check-In</option><option>Meal</option>
            </select>
            <button type="button" data-a="ecoPostSubmit" class="p" style="min-height:40px;padding:6px 16px">Post (+20 XP)</button>
          </div>
        </div>
        ${(d.feed || []).map(p => `
          <div class="g">
            <div class="row" style="margin:0 0 6px">
              <div><b>${esc(p.author)}</b><br><small>${esc(p.gymName)} · ${esc(p.createdAt || '')}</small></div>
              <span class="chip lime">🔥 ${p.streakBadge}d · ${esc(p.tag)}</span>
            </div>
            <p style="font-size:14px;margin:6px 0 10px">${esc(p.caption)}</p>
            ${p.imageData ? `<img src="${esc(p.imageData)}" style="width:100%;border-radius:16px;margin-bottom:8px;max-height:300px;object-fit:cover">` : ''}
            <button type="button" data-a="ecoLikePost" data-v="${esc(p.id)}" class="${p.likedByMe ? 'p' : ''}" style="min-height:34px;padding:4px 12px;font-size:12px">${p.likedByMe ? '❤️' : '🤍'} ${p.likesCount}</button>
          </div>`).join('') || '<div class="g" style="text-align:center"><small>Be the first to share a transformation post!</small></div>'}`;
    }

    if (E.subTab === 'coach') {
      const quick = ['Sore legs today', 'Plateau on bench press', 'Budget meal under ₹80', '25 min busy workout', 'Fat loss blueprint'];
      body = `
        <div class="g">
          <div class="row" style="margin:0 0 8px">
            <div><b style="font-size:18px;font-family:'Anybody',sans-serif">🤖 AI Coach Auto-Pilot</b><br><small>Instant Indian diet swaps, plateaus &amp; recovery cues</small></div>
          </div>
          <div class="eco-pills" style="margin-bottom:10px">
            ${quick.map(q => `<button type="button" data-a="ecoCoachQuick" data-v="${esc(q)}">${esc(q)}</button>`).join('')}
          </div>
          <div id="eco-chat-box" class="eco-chat">
            ${(d.coachHistory || []).length ? d.coachHistory.map(m => `<div class="eco-msg ${m.role}">${esc(m.content).replace(/\n/g, '<br>')}</div>`).join('') : `<div class="eco-msg assistant">Hey ${esc(GYM.member.name)}! Tap a quick prompt above or ask me anything about your sets, diet, soreness, or goals.</div>`}
          </div>
          <div style="display:flex;gap:8px;margin-top:10px">
            <input id="eco-coach-in" placeholder="Ask Coach AI anything…" style="flex:1">
            <button type="button" data-a="ecoCoachSend" class="p" ${E.coachBusy ? 'disabled' : ''}>${E.coachBusy ? '…' : 'Send'}</button>
          </div>
        </div>`;
    }

    if (E.subTab === 'trainers') {
      body = `
        <div class="g" style="background:linear-gradient(135deg,#063454,#0663a8);color:#fff">
          <b style="font-size:17px;font-family:'Anybody',sans-serif">🏅 Verified Trainer Marketplace</b>
          <small style="display:block;color:#cfe9ff">1-on-1 online/offline coaching &amp; 10-second lift video form checks</small>
        </div>
        ${(d.trainers || []).map(tr => `
          <div class="g">
            <div class="row" style="margin:0 0 6px;align-items:flex-start">
              <div style="display:flex;gap:10px;align-items:center">
                <div style="width:48px;height:48px;border-radius:16px;background:var(--soft);display:grid;place-items:center;font-size:24px">${esc(tr.avatarEmoji)}</div>
                <div>
                  <b style="font-size:15px">${esc(tr.name)} ${tr.isVerified ? '✅' : ''}</b><br>
                  <small>${esc(tr.specialty)} · ${tr.experienceYears} yrs</small>
                </div>
              </div>
              <span class="chip lime">⭐ ${tr.rating}</span>
            </div>
            <p class="m" style="font-size:12.5px;margin:6px 0">${esc(tr.bio || '')}</p>
            <div class="row" style="margin:8px 0 0;gap:8px">
              <button type="button" data-a="ecoBookTrainer" data-id="${esc(tr.id)}" data-type="coaching" data-name="${esc(tr.name)}" data-price="${tr.monthlyPrice}" class="p" style="flex:1;min-height:40px;font-size:12px">1:1 Coach ₹${tr.monthlyPrice}/mo</button>
              <button type="button" data-a="ecoBookTrainer" data-id="${esc(tr.id)}" data-type="form_check" data-name="${esc(tr.name)}" data-price="${tr.formCheckPrice}" style="flex:1;min-height:40px;font-size:12px">🎥 Form Check ₹${tr.formCheckPrice}</button>
            </div>
          </div>`).join('')}
        ${(d.trainerBookings || []).length ? `<div class="g"><h2>My Coach Bookings</h2>${d.trainerBookings.map(b => `<div class="eco-swap-row" style="margin:6px 0"><div><b>${esc(b.trainerName)}</b> · <span class="chip">${esc(b.type === 'form_check' ? 'Form Check' : 'Coaching')}</span><br><small>${esc(b.bookingCode)} · ${esc(b.status)}${b.coachFeedback ? ` · Feedback: <b>${esc(b.coachFeedback)}</b>` : ''}</small></div><b>₹${b.amount}</b></div>`).join('')}</div>` : ''}`;
    }

    if (E.subTab === 'dropship') {
      const ds = d.dropship || { products: [], orders: [] };
      body = `
        <div class="g" style="background:linear-gradient(135deg,#07131f,#1e3a5f);color:#fff">
          <b style="font-size:17px;font-family:'Anybody',sans-serif">📦 Verified Supplement Drops</b>
          <small style="display:block;color:#cbd5e1">Lab-tested, QR-batch authentic supplements shipped directly to your door.</small>
        </div>
        <div class="store">
          ${(ds.products || []).map(p => `
            <div class="pcard" style="cursor:default">
              <div class="pimg" style="height:110px;background:linear-gradient(135deg,#e7f6ff,#ffffff)"><span style="font-size:40px">${p.category === 'Protein' ? '🥤' : (p.category === 'Creatine' ? '⚡' : '🔥')}</span></div>
              <div class="pb">
                <span class="chip ok" style="font-size:9.5px;align-self:flex-start;padding:2px 7px">QR ${esc(p.authBatchCode || 'VERIFIED')}</span>
                <b style="font-size:13px;line-height:1.25;margin-top:4px">${esc(p.name)}</b>
                <small style="font-size:11px">${esc(p.brand)}</small>
                <div style="margin:4px 0"><b style="color:var(--o);font-size:15px">₹${p.price}</b> <small style="text-decoration:line-through">₹${p.mrp}</small></div>
                <button type="button" data-a="ecoOrderDrop" data-id="${esc(p.id)}" data-name="${esc(p.name)}" data-price="${p.price}" class="pbtn" style="border:0;width:100%;min-height:36px">Order Now</button>
              </div>
            </div>`).join('')}
        </div>
        ${(ds.orders || []).length ? `<div class="g" style="margin-top:12px"><h2>My Dropship Orders</h2>${ds.orders.map(o => `<div class="row"><span><b>${esc(o.productName)}</b><br><small>${esc(o.orderCode)} · ${esc(o.createdAt)}</small></span><span class="chip ok">${esc(o.status)}</span></div>`).join('')}</div>` : ''}`;
    }

    if (E.subTab === 'health') {
      const h = d.health || { stepsToday: 0, stepGoal: 10000, source: 'Manual', lastSynced: 'Never' };
      const pct = Math.min(100, Math.round((h.stepsToday / h.stepGoal) * 100));
      const kcalBurn = Math.round(h.stepsToday * 0.04);
      body = `
        <div class="g" style="text-align:center">
          <div class="ring" style="width:146px;height:146px;margin:6px auto 12px;--v:${pct};background:conic-gradient(#0663a8 calc(var(--v)*1%),rgba(6,99,168,.15) 0)">
            <div style="width:120px;height:120px">
              <b style="font-size:26px;font-family:'Anybody',sans-serif">${h.stepsToday.toLocaleString()}</b>
              <small>/ ${h.stepGoal.toLocaleString()} steps</small>
            </div>
          </div>
          <div class="row" style="justify-content:center;gap:8px;margin-bottom:8px">
            <span class="chip lime">~${kcalBurn} kcal</span>
            <span class="chip">${esc(h.source)}</span>
          </div>
          <small>Last sync: ${esc(h.lastSynced)}</small>
          <div class="eco-pills" style="justify-content:center;margin:12px 0">
            <button type="button" data-a="ecoQuickSteps" data-v="1000">+1K</button>
            <button type="button" data-a="ecoQuickSteps" data-v="2500">+2.5K</button>
            <button type="button" data-a="ecoQuickSteps" data-v="10000" class="p">Hit 10K (+50 XP)</button>
          </div>
          <div style="display:flex;gap:8px;margin-top:8px">
            <input id="eco-steps-in" type="number" min="0" max="100000" value="${h.stepsToday}" placeholder="Enter steps">
            <select id="eco-steps-src" style="width:auto">
              <option>Health Connect</option><option>Google Fit</option><option>Apple Health</option><option>Device Sensor</option>
            </select>
            <button type="button" data-a="ecoSyncSteps" class="p">Sync</button>
          </div>
          <button type="button" data-a="ecoToggleSensor" style="width:100%;margin-top:10px;min-height:42px">${E.sensorActive ? '⏹ Stop Live Step Sensor' : '📱 Start Live Motion Step Counter'}</button>
        </div>`;
    }

    return bar + body;
  };

  window.bmMakeStoryCard = function (GYM) {
    const c = document.createElement('canvas');
    c.width = 1080; c.height = 1920;
    const ctx = c.getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 1080, 1920);
    grad.addColorStop(0, '#063454');
    grad.addColorStop(0.55, '#0a5b8c');
    grad.addColorStop(1, '#38bdf8');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 1080, 1920);

    // Accent glow circle
    ctx.fillStyle = 'rgba(198,244,50,0.20)';
    ctx.beginPath(); ctx.arc(540, 820, 420, 0, Math.PI * 2); ctx.fill();

    // Brand top
    ctx.fillStyle = '#c6f432';
    ctx.font = '900 58px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('BODYMAXXING', 540, 210);
    ctx.fillStyle = 'rgba(255,255,255,0.85)';
    ctx.font = '700 32px sans-serif';
    ctx.fillText('VERIFIED ATHLETE PROOF', 540, 268);

    // Main Card
    ctx.fillStyle = 'rgba(255,255,255,0.95)';
    ctx.beginPath();
    ctx.roundRect(100, 440, 880, 940, 56);
    ctx.fill();

    ctx.fillStyle = '#07131f';
    ctx.font = '900 72px sans-serif';
    ctx.fillText((GYM.member.name || 'ATHLETE').toUpperCase(), 540, 620);

    ctx.fillStyle = '#ff6a1a';
    ctx.font = '900 180px sans-serif';
    ctx.fillText(`🔥 ${GYM.member.streakCurrent || 0}`, 540, 880);
    ctx.fillStyle = '#456079';
    ctx.font = '800 44px sans-serif';
    ctx.fillText('DAY STREAK UNSTOPPABLE', 540, 955);

    const tier = window.BM_ECO.data?.league?.tier || GYM.member.leagueTier || 'Bronze';
    const xp = window.BM_ECO.data?.league?.totalXp || GYM.member.totalXp || 0;
    ctx.fillStyle = '#063454';
    ctx.font = '800 42px sans-serif';
    ctx.fillText(`${tier.toUpperCase()} LEAGUE · ${xp} XP`, 540, 1110);

    ctx.fillStyle = '#07131f';
    ctx.font = '700 34px sans-serif';
    ctx.fillText(GYM.gym?.gymName || 'FREE HOME WORKOUT ARENA', 540, 1210);
    ctx.fillStyle = '#64748b';
    ctx.font = '600 30px sans-serif';
    ctx.fillText(new Date().toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }), 540, 1280);

    ctx.fillStyle = '#fff';
    ctx.font = '700 34px sans-serif';
    ctx.fillText('Train with me on BodyMaxxing', 540, 1580);

    const url = c.toDataURL('image/png');
    const d = document.getElementById('dlg');
    d.innerHTML = `<div class="dlg-handle"></div><h2>Your Story Card</h2><img src="${url}" style="width:100%;max-height:54vh;object-fit:contain;border-radius:18px;margin-bottom:12px"><div class="row"><a href="${url}" download="bodymaxxing-story.png" class="p" style="flex:1;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border-radius:999px;min-height:46px;font-weight:800">Download PNG</a><button type="button" data-a="close">Close</button></div>`;
    d.open || d.showModal();
  };
})();

/* The Sun Hospital — Bento home page behaviour. No dependencies. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const store = {
    get: (k, s = localStorage) => { try { return s.getItem(k); } catch { return null; } },
    set: (k, v, s = localStorage) => { try { s.setItem(k, v); } catch { /* private mode */ } },
  };
  const esc = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const DATA = window.TSH_DATA || { departments: [], doctors: [], tests: [] };
  const TONES = ['var(--c1)', 'var(--c4)', 'var(--c2)', 'var(--c3)'];
  const initials = (n) => n.replace(/^Dr\.?\s*/, '').split(/\s+/).filter(Boolean).slice(0, 2).map((s) => s[0]).join('').toUpperCase();

  /* ---------- toast ---------- */
  const toast = (msg) => {
    const t = $('#toast'); $('span', t).textContent = msg; t.classList.add('show');
    clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove('show'), 3400);
  };

  /* ---------- preview controls: palette + confirm tags ---------- */
  const setPalette = (p) => {
    document.documentElement.dataset.palette = p;
    $$('[data-palette-btn]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.paletteBtn === p)));
    store.set('tsh-palette', p);
  };
  setPalette(new URLSearchParams(location.search).get('palette') || store.get('tsh-palette') || 'sunrise');
  $$('[data-palette-btn]').forEach((b) => b.addEventListener('click', () => setPalette(b.dataset.paletteBtn)));
  $('#toggle-confirm')?.addEventListener('click', (e) => {
    const on = document.body.classList.toggle('hide-confirm');
    e.currentTarget.setAttribute('aria-pressed', String(on));
  });

  /* ---------- mobile menu ---------- */
  const menu = $('#menu'), burger = $('.burger');
  const setMenu = (open) => { menu.classList.toggle('open', open); burger.setAttribute('aria-expanded', String(open)); document.body.style.overflow = open ? 'hidden' : ''; };
  burger.addEventListener('click', () => setMenu(true));
  $('.menu__x').addEventListener('click', () => setMenu(false));
  $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));
  addEventListener('keydown', (e) => { if (e.key === 'Escape' && menu.classList.contains('open')) setMenu(false); });

  /* ---------- language (Google Translate via the googtrans cookie) ---------- */
  const currentLang = () => (/(^|;\s*)googtrans=[^;]*\/bn/.test(document.cookie) ? 'bn' : 'en');
  const writeLang = (lang) => {
    const v = lang === 'bn' ? '/en/bn' : '';
    const exp = lang === 'bn' ? '' : ';expires=Thu, 01 Jan 1970 00:00:01 GMT';
    document.cookie = `googtrans=${v};path=/${exp}`;
    document.cookie = `googtrans=${v};path=/;domain=${location.hostname}${exp}`;
    document.cookie = `googtrans=${v};path=/;domain=.${location.hostname}${exp}`;
  };
  $$('[data-lang]').forEach((b) => {
    b.setAttribute('aria-pressed', String(b.dataset.lang === currentLang()));
    b.addEventListener('click', () => { if (b.dataset.lang !== currentLang()) { writeLang(b.dataset.lang); location.reload(); } });
  });
  if (currentLang() === 'bn') {
    /* keep phone numbers dialable — the widget would turn them into Bengali numerals */
    $$('a[href^="tel:"], a[href^="mailto:"]').forEach((a) => a.setAttribute('translate', 'no'));
    const mount = document.createElement('div'); mount.id = 'google_translate_element'; document.body.appendChild(mount);
    window.tshTranslateInit = () => new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: 'bn', autoDisplay: false }, 'google_translate_element');
    const s = document.createElement('script');
    s.src = 'https://translate.google.com/translate_a/element.js?cb=tshTranslateInit';
    s.onerror = () => { writeLang('en'); $$('[data-lang]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.lang === 'en'))); };
    document.body.appendChild(s);
  }

  /* ---------- hero: choose video, then open the doors ---------- */
  const hero = $('#hero'), video = $('.hero__video', hero);
  video.src = matchMedia('(max-aspect-ratio: 4/5)').matches ? video.dataset.tall : video.dataset.wide;
  let n = 0;
  $$('[data-split]', hero).forEach((w) => {
    w.innerHTML = [...w.textContent].map((c) => `<span class="ch" style="--i:${n++}" aria-hidden="true">${esc(c)}</span>`).join('');
  });
  const playIntro = () => {
    hero.classList.remove('is-open');
    try { video.currentTime = 0; } catch { /* not loaded yet */ }
    void hero.offsetWidth;
    const go = () => { hero.classList.add('is-open'); video.play().catch(() => {}); };
    reduced ? go() : setTimeout(go, 700);
  };
  if (video.readyState >= 2) playIntro();
  else {
    video.addEventListener('loadeddata', playIntro, { once: true });
    setTimeout(() => { if (!hero.classList.contains('is-open')) playIntro(); }, 2500);   // slow network: open anyway on the poster
  }
  $('#replay').addEventListener('click', playIntro);
  $('#pause').addEventListener('click', (e) => {
    const b = e.currentTarget, paused = video.paused;
    paused ? video.play() : video.pause();
    b.innerHTML = `<i class="fa-solid fa-${paused ? 'pause' : 'play'}"></i>`;
    b.setAttribute('aria-label', paused ? 'Pause video' : 'Play video');
  });

  /* lazy background video in the About photo tile */
  const lazyVid = $('[data-lazy-src]');
  if (lazyVid && !reduced) {
    new IntersectionObserver((es, o) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      lazyVid.src = lazyVid.dataset.lazySrc; lazyVid.play().catch(() => {}); o.disconnect();
    }), { rootMargin: '200px' }).observe(lazyVid);
  }

  /* ---------- today tile: date + OPD open/closed (Mon–Sat 9–17, to confirm) ---------- */
  const now = new Date();
  $('#today-day').textContent = now.toLocaleDateString('en-IN', { weekday: 'long' });
  $('#today-date').textContent = now.toLocaleDateString('en-IN', { day: 'numeric', month: 'short' });
  const opdOpen = now.getDay() !== 0 && now.getHours() >= 9 && now.getHours() < 17;
  const opd = $('#opd-status');
  opd.textContent = opdOpen ? 'Open now' : 'Closed now';
  opd.classList.toggle('is-closed', !opdOpen);
  if (!opdOpen) $('#opd-text').textContent = now.getDay() === 0
    ? 'Closed on Sundays — opens Monday at 9am. Emergency is open.'
    : 'Opens again at 9am (Monday to Saturday). Emergency is open now.';
  $('#year').textContent = now.getFullYear();

  /* ---------- counters ---------- */
  const countIO = new IntersectionObserver((es) => es.forEach((e) => {
    if (!e.isIntersecting) return;
    const el = e.target, end = +el.dataset.count, suf = el.dataset.suffix || '';
    countIO.unobserve(el);
    if (reduced) return;
    const t0 = performance.now();
    const tick = (t) => { const p = Math.min(1, (t - t0) / 1400); el.textContent = Math.round(end * (1 - (1 - p) ** 3)) + suf; if (p < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  }), { threshold: .6 });
  $$('[data-count]').forEach((el) => countIO.observe(el));

  /* ---------- doctors by department ---------- */
  const deptBySlug = Object.fromEntries(DATA.departments.map((d, i) => [d.slug, { ...d, tone: TONES[i % 4] }]));
  const doctors = DATA.doctors.map(([name, spec, qual, dept], i) => ({ i, name, spec, qual, dept, tone: deptBySlug[dept]?.tone || TONES[i % 4] }));

  /* ---------- specialities ---------- */
  const grid = $('#spec-grid'), panel = $('#spec-panel');
  grid.innerHTML = DATA.departments.map((d, i) => {
    const count = doctors.filter((x) => x.dept === d.slug).length;
    return `<button type="button" class="sp" data-slug="${esc(d.slug)}" style="--tone:${TONES[i % 4]}" aria-pressed="false">
      <i class="fa-solid ${esc(d.icon)}" aria-hidden="true"></i><b>${esc(d.name)}</b>${count ? `<small>${count} doctor${count > 1 ? 's' : ''}</small>` : ''}</button>`;
  }).join('');
  const showDept = (slug, scroll) => {
    const d = deptBySlug[slug]; if (!d) return;
    $$('.sp', grid).forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.slug === slug)));
    const docs = doctors.filter((x) => x.dept === slug);
    panel.style.setProperty('--tone', d.tone);
    panel.innerHTML = `
      <span class="tile__ico"><i class="fa-solid ${esc(d.icon)}"></i></span>
      <h3>${esc(d.name)}</h3>
      <p>${esc(d.lead)}</p>
      ${d.conditions.length ? `<h4>Conditions we treat</h4><div class="chips">${d.conditions.map((c) => `<span>${esc(c)}</span>`).join('')}</div>` : ''}
      ${docs.length ? `<h4>Your doctors</h4><div class="spec__docs">${docs.map((x) => `<button type="button" data-doc="${x.i}"><span class="av">${initials(x.name)}</span>${esc(x.name)}</button>`).join('')}</div>` : ''}
      <button class="btn btn--white" data-open="dlg-book" data-pick="${esc(d.name)}"><i class="fa-solid fa-calendar-check"></i> Book in ${esc(d.name.split(' & ')[0])}</button>`;
    if (scroll && innerWidth <= 1020) panel.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
  };
  grid.addEventListener('click', (e) => { const b = e.target.closest('.sp'); if (b) showDept(b.dataset.slug, true); });
  if (DATA.departments[0]) showDept(DATA.departments[1]?.slug || DATA.departments[0].slug);

  /* ---------- doctors carousel + filters ---------- */
  const FILTERS = [
    ['all', 'All'],
    ['heart', 'Heart', ['cardiology', 'cardio-thoracic-vascular-surgery']],
    ['bone', 'Bone & spine', ['orthopedics', 'physiotherapy']],
    ['brain', 'Brain & nerves', ['neurology']],
    ['surgery', 'Surgery', ['general-surgery', 'plastic-surgery', 'maxillofacial-surgery']],
    ['women', 'Women', ['gynecology']],
    ['kidney', 'Kidney & urology', ['nephrology', 'urology']],
    ['gut', 'Stomach & liver', ['gastroenterology']],
    ['ent', 'ENT', ['ent']],
    ['gp', 'Physicians', ['medicine', 'general-physician', 'dietetics']],
    ['dx', 'Lab & imaging', ['radiology', 'pathology']],
  ];
  const docsEl = $('#docs'), filtersEl = $('#doc-filters');
  filtersEl.innerHTML = FILTERS.map(([k, l]) => `<button type="button" data-f="${k}" aria-pressed="${k === 'all'}">${esc(l)}</button>`).join('');
  const renderDocs = (key) => {
    const f = FILTERS.find((x) => x[0] === key);
    const list = key === 'all' ? doctors : doctors.filter((d) => f[2].includes(d.dept));
    docsEl.innerHTML = list.map((d) => `
      <article class="doc" style="--tone:${d.tone}">
        <div class="doc__top"><span class="doc__dept">${esc(deptBySlug[d.dept]?.name.split(' & ')[0] || '')}</span><span class="av-lg">${initials(d.name)}</span></div>
        <div class="doc__body"><h3>${esc(d.name)}</h3><span class="doc__spec">${esc(d.spec)}</span><span class="doc__q">${esc(d.qual)}</span>
          <div class="doc__btns"><button type="button" data-doc="${d.i}">Profile</button><button type="button" class="solid" data-doc="${d.i}">Book</button></div>
        </div>
      </article>`).join('');
    docsEl.scrollLeft = 0;
  };
  filtersEl.addEventListener('click', (e) => {
    const b = e.target.closest('[data-f]'); if (!b) return;
    $$('[data-f]', filtersEl).forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    renderDocs(b.dataset.f);
  });
  renderDocs('all');
  $$('[data-scroll]').forEach((b) => b.addEventListener('click', () => docsEl.scrollBy({ left: +b.dataset.scroll * docsEl.clientWidth * .8, behavior: reduced ? 'auto' : 'smooth' })));

  /* doctor popup — opened from the carousel or the speciality panel */
  const SLOTS = ['Mon 10:00', 'Mon 17:30', 'Tue 11:00', 'Wed 10:30', 'Thu 18:00', 'Sat 10:00'];
  let activeDoc = null;
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-doc]'); if (!b) return;
    activeDoc = doctors[+b.dataset.doc]; if (!activeDoc) return;
    const dlg = $('#dlg-doc');
    dlg.style.setProperty('--tone', activeDoc.tone);
    $('#doc-t').textContent = activeDoc.name;
    $('#doc-spec').textContent = activeDoc.spec;
    $('#doc-q').textContent = `${activeDoc.qual} · ${deptBySlug[activeDoc.dept]?.name || ''}`;
    $('#doc-av').textContent = initials(activeDoc.name);
    $('#doc-slots').innerHTML = SLOTS.map((s) => `<button type="button" aria-pressed="false">${s}</button>`).join('');
    dlg.showModal();
  });
  $('#doc-slots').addEventListener('click', (e) => {
    const b = e.target.closest('button'); if (!b) return;
    $$('#doc-slots button').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
  });
  $('#doc-book').addEventListener('click', () => {
    const slot = $('#doc-slots [aria-pressed="true"]');
    if (!slot) { toast('Pick a slot first'); return; }
    $('#dlg-doc').close();
    toast(`Requested ${slot.textContent} with ${activeDoc.name}. Reception will call to confirm.`);
  });

  /* ---------- stacking cards ---------- */
  const cards = $$('.scard');
  const onScroll = () => {
    cards.forEach((c, i) => {
      const next = cards[i + 1]; if (!next) return;
      const a = c.getBoundingClientRect(), b = next.getBoundingClientRect();
      const p = Math.max(0, Math.min(1, 1 - (b.top - a.top) / a.height));
      c.style.transform = `scale(${1 - p * .06})`;
      c.style.filter = `brightness(${1 - p * .25})`;
    });
  };
  if (!reduced) { addEventListener('scroll', onScroll, { passive: true }); onScroll(); }

  /* ---------- test search ---------- */
  const rupee = (v) => '₹' + v.toLocaleString('en-IN');
  const testsEl = $('#tests');
  const renderTests = (q = '') => {
    const words = q.toLowerCase().trim().split(/\s+/).filter(Boolean);
    const alias = { sugar: 'hba1c', thyroid: 'thyroid', kidney: 'kidney', liver: 'liver', cholesterol: 'lipid', blood: 'blood' };
    const list = DATA.tests.filter(([name]) => words.every((w) => name.toLowerCase().includes(alias[w] || w)));
    testsEl.innerHTML = list.length
      ? list.map(([name, icon, price, offer]) => `<div class="test"><i class="fa-solid ${esc(icon)}"></i><b>${esc(name)}</b><span>${offer ? `<s>${rupee(price)}</s>${rupee(offer)}` : rupee(price)}</span></div>`).join('')
      : `<p class="tests__empty">No test called “${esc(q)}” on the list yet. Call reception on +91 83730 95421 — the lab runs many more tests than shown here.</p>`;
  };
  renderTests();
  $('#test-q').addEventListener('input', (e) => renderTests(e.target.value));

  /* ---------- speciality <select>s in both booking forms ---------- */
  const options = ['Not sure — help me choose', 'Health check-up', ...DATA.departments.map((d) => d.name)];
  $$('[data-dept-select]').forEach((s) => { s.innerHTML = options.map((o) => `<option>${esc(o)}</option>`).join(''); });

  /* ---------- cashless partners (from the hospital brochure) ---------- */
  // logo: drop a file path here when the client sends logos; the initials badge is the fallback
  const LOGO = (f) => `assets/partners/${f}.png`;
  // names as printed in the brochure; `now` = the company's current trading name
  const PARTNERS = [
    { name: 'Swasthya Sathi', type: 'scheme', logo: LOGO('swasthya-sathi'), tone: 'var(--c1)', note: 'West Bengal government health cover for families.', bring: 'the Swasthya Sathi card and Aadhaar of the patient' },
    { name: 'West Bengal Health Scheme', type: 'scheme', logo: LOGO('wb-govt-emblem'), tone: 'var(--c3)', note: 'For state government employees, pensioners and their families.', bring: 'your WBHS card and photo ID' },
    { name: 'West Bengal Police', type: 'scheme', logo: LOGO('wb-govt-emblem'), tone: 'var(--c4)', note: 'For West Bengal Police personnel and their families.', bring: 'your police health card and service ID' },
    { name: 'Bajaj Allianz Insurance', now: 'Now Bajaj General Insurance', type: 'Insurer', logo: LOGO('bajaj-general') },
    { name: 'SBI General Insurance', type: 'Insurer', logo: LOGO('sbi-general') },
    { name: 'Chola MS General Insurance', type: 'Insurer', logo: LOGO('chola-ms') },
    { name: 'Care Health TPA', type: 'TPA', logo: LOGO('care-health') },
    { name: 'Heritage TPA', type: 'TPA', logo: LOGO('heritage-health') },
    { name: 'Safeway Insurance TPA Ltd.', now: 'Now Health Assist TPA', type: 'TPA', logo: LOGO('health-assist') },
    { name: 'Genins India TPA', type: 'TPA', logo: LOGO('genins-india') },
    { name: 'Ericson TPA', type: 'TPA', logo: LOGO('ericson-tpa') },
    { name: 'HI TPA', now: 'Health India TPA', type: 'TPA', logo: LOGO('health-india-tpa') },
  ];
  const schemes = PARTNERS.filter((p) => p.type === 'scheme');
  const insurers = PARTNERS.filter((p) => p.type !== 'scheme');
  const typeLabel = (p) => (p.type === 'scheme' ? 'Govt. scheme' : p.type);

  const schemesEl = $('#pt-schemes');
  if (schemesEl) schemesEl.innerHTML = schemes.map((p) => `
    <article class="tile pt-scheme" style="background:${p.tone}">
      <span class="pt-scheme__tag">Govt. scheme</span>
      <span class="pt-scheme__logo"><img src="${esc(p.logo)}" alt="${esc(p.name)} logo" loading="lazy"></span>
      <h3>${esc(p.name)}</h3><p>${esc(p.note)}</p>
    </article>`).join('');

  const insEl = $('#pt-ins');
  if (insEl) insEl.innerHTML = insurers.map((p, i) => `
    <div class="pc" style="--tone:${TONES[i % 4]}">
      <span class="pc__logo"><img src="${esc(p.logo)}" alt="${esc(p.name)} logo" loading="lazy"></span>
      <span><b>${esc(p.name)}</b><small>${p.now ? esc(p.now) + ' · ' : ''}${p.type}</small></span>
    </div>`).join('');

  // strip under the hero squares: small logos scrolling past
  $$('[data-partner-track]').forEach((track) => {
    const item = (p, hidden) => `<span class="marquee__item marquee__item--logo"${hidden ? ' aria-hidden="true"' : ''}><img src="${esc(p.logo)}" alt="${hidden ? '' : esc(p.name)}" loading="lazy"></span>`;
    track.innerHTML = PARTNERS.map((p) => item(p)).join('') + PARTNERS.map((p) => item(p, true)).join('');
  });

  /* ---------- partner logo carousel: auto-advances one card at a time, loops seamlessly ---------- */
  /* Generic looping carousel: auto-advances one card, wraps seamlessly using a cloned set,
     pauses on hover / focus / hidden tab / off-screen, no autoplay with reduced motion. */
  const loopCarousel = ({ root, track, dots, arrows, items, render, label, every = 2600 }) => {
    if (!root || !items.length) return;
    const N = items.length;
    track.innerHTML = items.map((it, i) => render(it, i, false)).join('') + items.map((it, i) => render(it, i, true)).join('');
    dots.innerHTML = items.map((it) => `<button type="button" aria-label="${esc(label(it))}"></button>`).join('');
    let idx = 0, timer = null;
    const step = () => track.children[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
    const paint = (animate = true) => {
      track.classList.toggle('is-moving', animate);
      track.style.transform = `translateX(${-idx * step()}px)`;
      $$('button', dots).forEach((d, i) => d.setAttribute('aria-current', String(i === idx % N)));
    };
    const go = (to) => {
      if (to < 0) { idx = N; paint(false); void track.offsetWidth; to = N - 1; }
      idx = to; paint(true);
    };
    track.addEventListener('transitionend', (e) => { if (e.target === track && idx >= N) { idx -= N; paint(false); } });
    const start = () => { if (!reduced && !timer) timer = setInterval(() => go(idx + 1), every); };
    const stop = () => { clearInterval(timer); timer = null; };
    arrows.forEach((b) => b.addEventListener('click', () => { stop(); go(idx + +b.dataset.dir); start(); }));
    dots.addEventListener('click', (e) => { const b = e.target.closest('button'); if (!b) return; stop(); go([...dots.children].indexOf(b)); start(); });
    root.addEventListener('mouseenter', stop); root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop); root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    addEventListener('resize', () => paint(false));
    new IntersectionObserver(([e]) => (e.isIntersecting ? start() : stop())).observe(root);
    paint(false);
  };

  /* partner logos before the footer */
  loopCarousel({
    root: $('#pcar'), track: $('#pcar-track'), dots: $('#pcar-dots'), arrows: $$('[data-pc]'),
    items: PARTNERS, label: (p) => p.name,
    render: (p, i, clone) => `
      <article class="plogo" style="--tone:${p.tone || TONES[i % 4]}"${clone ? ' aria-hidden="true"' : ''}>
        <div class="plogo__art"><img src="${esc(p.logo)}" alt="${clone ? '' : esc(p.name) + ' logo'}" loading="lazy"></div>
        <div class="plogo__foot"><span><b>${esc(p.name)}</b>${p.now ? `<em>${esc(p.now)}</em>` : ''}</span><small>${typeLabel(p)}</small></div>
      </article>`,
  });

  /* ---------- Google reviews ----------
     Mock-up data. On the PHP site these come from the Google Places API
     (rating, user_ratings_total and the 5 latest reviews), cached once a day. */
  const GOOGLE = {
    rating: 4.5,              // SAMPLE — replace with the real Google rating
    count: 0,                 // SAMPLE — replace with the real review count
    readUrl: '#',             // Google Maps listing → "Reviews"
    writeUrl: '#',            // https://search.google.com/local/writereview?placeid=<PLACE_ID>
    reviews: [
      { name: 'Anjali Das', when: '2 weeks ago', stars: 5, text: 'I was seen within twenty minutes of walking into emergency, and the doctor explained every step in Bangla before anything was signed.' },
      { name: 'Rakesh Sarkar', when: '3 weeks ago', stars: 5, text: 'My father spent eleven days in the ICU. Somebody from the team called us with an update every single evening, unprompted.' },
      { name: 'Farida Begum', when: '1 month ago', stars: 5, text: 'The maternity block staff stayed past their shift until my daughter was born. I have never been treated like that in a hospital.' },
      { name: 'Prabir Ghosh', when: '1 month ago', stars: 5, text: 'Knee replacement in March, walking unaided by May. The physio team called every week to check I was doing the exercises.' },
      { name: 'Nasreen Khatun', when: '2 months ago', stars: 4, text: 'Billing desk came to the bed rather than making us queue downstairs. Small thing, but it mattered that day.' },
      { name: 'Sujoy Mondal', when: '2 months ago', stars: 3, text: 'Waited over an hour past my appointment slot in the clinic. Staff were apologetic but nobody told me until I asked.' },
    ],
  };
  const starRow = (n, max = 5) => `<span class="stars" style="--fill:${(n / max) * 100}%" role="img" aria-label="${n} out of ${max} stars"><span>★★★★★</span><span aria-hidden="true">★★★★★</span></span>`;
  const gScore = $('#g-score');
  if (gScore) {
    gScore.textContent = GOOGLE.rating.toFixed(1);
    $('#g-stars').innerHTML = starRow(GOOGLE.rating);
    $('#g-count').textContent = GOOGLE.count ? `${GOOGLE.count.toLocaleString('en-IN')} reviews` : 'Reviews on Google';
    $('#g-read').href = GOOGLE.readUrl; $('#g-write').href = GOOGLE.writeUrl;
  }
  loopCarousel({
    root: $('#gcar'), track: $('#gcar-track'), dots: $('#gcar-dots'), arrows: $$('[data-gr]'),
    items: GOOGLE.reviews, label: (r) => `Review by ${r.name}`, every: 4200,
    render: (r, i, clone) => `
      <article class="grev"${clone ? ' aria-hidden="true"' : ''}>
        <header>
          <span class="grev__av" style="background:${TONES[i % 4]}">${esc(r.name[0])}</span>
          <span class="grev__who"><b>${esc(r.name)}</b><small>${esc(r.when)}</small></span>
          <svg class="grev__g" viewBox="0 0 48 48" aria-hidden="true"><use href="#g-logo"/></svg>
        </header>
        ${starRow(r.stars)}
        <p>${esc(r.text)}</p>
        <a class="grev__more" href="${esc(GOOGLE.readUrl)}" target="_blank" rel="noopener"${clone ? ' tabindex="-1"' : ''}>Read on Google</a>
      </article>`,
  });

  /* "check your cover" — every partner, plus the two other answers people need */
  const insSel = $('#ins-type');
  if (insSel) insSel.innerHTML =
    `<optgroup label="Government schemes">${schemes.map((p) => `<option>${esc(p.name)}</option>`).join('')}</optgroup>` +
    `<optgroup label="Insurers & TPAs">${insurers.map((p) => `<option>${esc(p.name)}</option>`).join('')}</optgroup>` +
    '<optgroup label="Other"><option value="other">A different insurer</option><option value="self">No insurance — paying myself</option></optgroup>';

  /* ---------- popups ---------- */
  document.addEventListener('click', (e) => {
    const close = e.target.closest('[data-close]');
    if (close) close.closest('dialog')?.close();
    const open = e.target.closest('[data-open]');
    if (!open) return;
    const dlg = $('#' + open.dataset.open); if (!dlg) return;
    if (open.dataset.pick) $$('[data-dept-select]', dlg).forEach((s) => { s.value = open.dataset.pick; });
    if (!dlg.open) dlg.showModal();
  });
  $$('dialog').forEach((d) => d.addEventListener('click', (e) => { if (e.target === d) d.close(); }));

  if (!store.get('tsh-offer', sessionStorage)) {
    setTimeout(() => {
      if ($('dialog[open]') || menu.classList.contains('open')) return;
      $('#dlg-offer').showModal(); store.set('tsh-offer', '1', sessionStorage);
    }, 7000);
  }

  /* insurance check */
  $('#ins-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const v = insSel.value, p = PARTNERS.find((x) => x.name === v);
    let msg;
    if (p?.type === 'scheme') msg = `Yes — ${p.name} is cashless here. Bring ${p.bring} to the insurance desk on the ground floor.`;
    else if (p) msg = `Yes — ${p.name} is a cashless partner. Bring your policy card and photo ID; our desk raises the pre-authorisation before admission.`;
    else if (v === 'other') msg = 'Your insurer isn’t on our cashless list yet. You can pay and claim reimbursement — the insurance desk will give you every document your insurer asks for.';
    else msg = 'No problem. Ask the billing desk for a written estimate before any planned procedure. Emergency treatment always starts before payment.';
    const r = $('#ins-result'); $('span', r).textContent = msg; r.classList.add('show');
    r.querySelector('i').className = `fa-solid ${p ? 'fa-circle-check' : 'fa-circle-info'}`;
  });

  /* booking forms — mock-up only; the PHP site posts to /api/enquiries */
  $$('[data-form]').forEach((f) => f.addEventListener('submit', (e) => {
    e.preventDefault();
    f.closest('dialog')?.close(); f.reset();
    toast('Request sent. Reception will call you back within two working hours.');
  }));

})();

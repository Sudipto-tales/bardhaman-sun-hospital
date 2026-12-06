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
  const DATA = Object.assign({ base: '/', departments: [], doctors: [], tests: [], reviews: [], partners: [], reception: '' }, window.TSH_DATA);
  const TONES = ['var(--c1)', 'var(--c4)', 'var(--c2)', 'var(--c3)'];
  const initials = (n) => n.replace(/^(Prof\.?\s*)?Dr\.?\s*/i, '').split(/\s+/).filter(Boolean).slice(0, 2).map((s) => s[0]).join('').toUpperCase();
  const avatar = (d) => (d.photo ? `<img src="${esc(d.photo)}" alt="" loading="lazy">` : initials(d.name));
  const DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  const now = new Date();
  const today = DAYS[now.getDay()];

  const deptBySlug = Object.fromEntries(DATA.departments.map((d, i) => [d.slug, { ...d, tone: TONES[i % 4] }]));
  const doctors = DATA.doctors.map((d) => ({ ...d, toneVar: `var(--${d.tone || 'c1'})` }));
  const docBySlug = Object.fromEntries(doctors.map((d) => [d.slug, d]));
  const shortName = (name) => name.split(' & ')[0];

  const toast = (msg, isError) => {
    const t = $('#toast'); if (!t) return;
    $('span', t).textContent = msg;
    t.classList.toggle('is-error', !!isError); t.classList.add('show');
    $('i', t).className = `fa-solid ${isError ? 'fa-circle-exclamation' : 'fa-circle-check'}`;
    clearTimeout(toast.t); toast.t = setTimeout(() => t.classList.remove('show'), 4200);
  };

  const menu = $('#menu'), burger = $('.burger');
  const setMenu = (open) => { menu.classList.toggle('open', open); burger.setAttribute('aria-expanded', String(open)); document.body.style.overflow = open ? 'hidden' : ''; };
  if (menu && burger) {
    burger.addEventListener('click', () => setMenu(true));
    $('.menu__x').addEventListener('click', () => setMenu(false));
    $$('a', menu).forEach((a) => a.addEventListener('click', () => setMenu(false)));
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && menu.classList.contains('open')) setMenu(false); });
  }
  const header = $('.header');
  if (header) addEventListener('scroll', () => header.classList.toggle('is-scrolled', scrollY > 40), { passive: true });

  const LANGS = ['en', 'bn', 'as'];
  const currentLang = () => (/(?:^|;\s*)tsh_lang=(en|bn|as)/.exec(document.cookie) || [0, 'bn'])[1];
  const writeLang = (lang) => {
    if (!LANGS.includes(lang)) lang = 'en';
    const year = ';max-age=31536000';
    document.cookie = `tsh_lang=${lang};path=/${year}`;
    const v = lang === 'en' ? '' : `/en/${lang}`;
    const exp = lang === 'en' ? ';expires=Thu, 01 Jan 1970 00:00:01 GMT' : '';
    /* Google may have left its own googtrans on a parent domain; a stale one there
       outranks ours, so clear every level before writing */
    const parts = location.hostname.split('.');
    const domains = parts.map((_, i) => parts.slice(i).join('.')).filter((d) => d.includes('.'));
    const dead = ';expires=Thu, 01 Jan 1970 00:00:01 GMT';
    document.cookie = `googtrans=;path=/${dead}`;
    domains.forEach((d) => { document.cookie = `googtrans=;path=/;domain=${d}${dead}`; document.cookie = `googtrans=;path=/;domain=.${d}${dead}`; });
    if (lang !== 'en') {
      document.cookie = `googtrans=${v};path=/${exp}`;
      document.cookie = `googtrans=${v};path=/;domain=${location.hostname}${exp}`;
    }
  };
  const root = document.documentElement;
  const LABEL = { bn: 'বাংলা', en: 'English', as: 'অসমীয়া' };
  const markLang = (lang) => {
    $$('button[data-lang]').forEach((b) => {
      b.setAttribute('aria-pressed', String(b.dataset.lang === lang));
      if (b.getAttribute('role') === 'menuitemradio') b.setAttribute('aria-checked', String(b.dataset.lang === lang));
    });
    $$('.langdd__cur').forEach((c) => { c.textContent = LABEL[lang]; });
  };
  const dd = $('.langdd');
  let closeDd = () => {};
  if (dd) {
    const btn = $('.langdd__btn', dd), list = $('.langdd__list', dd), items = $$('button', list);
    const setOpen = (open) => {
      if (open === !list.hidden && !list.classList.contains('is-closing')) return;
      dd.classList.toggle('open', open); btn.setAttribute('aria-expanded', String(open));
      if (open) {
        list.classList.remove('is-closing'); list.hidden = false;
        (items.find((i) => i.dataset.lang === currentLang()) || items[0]).focus();
      } else if (reduced) list.hidden = true;
      else {
        list.classList.add('is-closing');
        list.addEventListener('animationend', () => { if (list.classList.contains('is-closing')) { list.classList.remove('is-closing'); list.hidden = true; } }, { once: true });
      }
    };
    closeDd = () => setOpen(false);
    btn.addEventListener('click', () => setOpen(list.hidden || list.classList.contains('is-closing')));
    document.addEventListener('click', (e) => { if (!dd.contains(e.target)) setOpen(false); });
    dd.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !list.hidden) { setOpen(false); btn.focus(); }
      if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && !list.hidden) {
        e.preventDefault();
        const i = items.indexOf(document.activeElement);
        items[(i + (e.key === 'ArrowDown' ? 1 : items.length - 1)) % items.length].focus();
      }
    });
  }
  let revealed = !root.classList.contains('tr-wait');
  const onReveal = [];
  const reveal = () => {
    root.classList.remove('tr-wait', 'tr-leave');
    if (!revealed) { revealed = true; onReveal.splice(0).forEach((fn) => fn()); }
  };
  const afterReveal = (fn) => (revealed ? fn() : onReveal.push(fn));
  const navIsTranslated = () => { const n = $('.header nav'); return !n || /[ঀ-৿]/.test(n.textContent); };
  const whenSettled = (done, cb, awaitChange, cap = 4000) => {
    let over = false, quiet;
    const check = () => { if (done()) finish(); };
    const mo = new MutationObserver(() => { clearTimeout(quiet); quiet = setTimeout(check, 250); });
    const t = setTimeout(() => finish(), cap);
    function finish() { if (over) return; over = true; mo.disconnect(); clearTimeout(quiet); clearTimeout(t); cb(); }
    mo.observe(document.body, { childList: true, characterData: true, subtree: true });
    if (!awaitChange) quiet = setTimeout(check, 250);
  };
  const isTranslated = () => root.classList.contains('translated-ltr') && navIsTranslated();
  const isOriginal = () => !root.classList.contains('translated-ltr') && !navIsTranslated();
  const restoreButton = () => {
    for (const f of $$('iframe.skiptranslate')) {
      try { const b = f.contentDocument && f.contentDocument.querySelector('[id$=".restore"]'); if (b) return b; } catch { /* cross-origin */ }
    }
    return null;
  };
  const unsplit = () => $$('.phero h1[data-orig]').forEach((h) => {
    h.innerHTML = h.dataset.orig; delete h.dataset.orig;
    if (h.dataset.autoLabel) { h.removeAttribute('aria-label'); delete h.dataset.autoLabel; }
  });
  let busy = false;
  const hardSwitch = (lang) => {
    root.dataset.trLabel = (window.tshLangLabel || {})[lang] || '';
    root.classList.remove('tr-busy');
    root.classList.add('tr-leave');
    setTimeout(() => location.reload(), 220);
  };
  const switchLang = async (lang) => {
    const from = currentLang();
    if (lang === from || busy) return;
    busy = true;
    writeLang(lang);
    markLang(lang);
    root.classList.add('tr-busy');
    try {
      if (lang === 'en') {
        const restore = restoreButton();
        if (!restore) throw new Error('no restore');
        restore.click();
        await new Promise((r) => whenSettled(isOriginal, r, true));
        root.lang = 'en'; delete root.dataset.lang;
      } else {
        const combo = await window.tshLoadTranslate();
        unsplit();
        $$('a[href^="tel:"], a[href^="mailto:"]').forEach((a) => a.setAttribute('translate', 'no'));
        root.lang = lang; root.dataset.lang = lang;
        combo.value = lang;
        combo.dispatchEvent(new Event('change'));
        await new Promise((r) => whenSettled(isTranslated, r, true, 6000));
      }
      writeLang(lang);
      root.classList.toggle('is-translated', lang !== 'en');
      root.classList.remove('tr-busy');
      busy = false;
    } catch {
      hardSwitch(lang);
    }
  };
  markLang(currentLang());
  $$('button[data-lang]').forEach((b) => b.addEventListener('click', () => {
    closeDd();
    if (menu && menu.contains(b)) setMenu(false);
    switchLang(b.dataset.lang);
  }));
  addEventListener('pageshow', (e) => {
    if (!e.persisted) return;
    root.classList.remove('tr-leave', 'tr-busy');
    busy = false;
    if ((root.dataset.lang || 'en') !== currentLang()) location.reload();
    else markLang(currentLang());
  });
  if (currentLang() !== 'en') {
    $$('a[href^="tel:"], a[href^="mailto:"]').forEach((a) => a.setAttribute('translate', 'no'));
    if (window.tshTranslateFailed) reveal();
    else whenSettled(isTranslated, reveal);
    setTimeout(reveal, 4000);
  }

  const splitChars = (root, start = 0) => {
    let n = start;
    const walk = (node) => {
      [...node.childNodes].forEach((c) => {
        if (c.nodeType === 3) {
          const frag = document.createDocumentFragment();
          c.textContent.split(/(\s+)/).forEach((word) => {
            if (!word) return;
            if (/^\s+$/.test(word)) { frag.append(' '); return; }
            const w = document.createElement('span'); w.className = 'w';
            w.innerHTML = [...word].map((ch) => `<span class="ch" style="--i:${n++}" aria-hidden="true">${esc(ch)}</span>`).join('');
            frag.append(w);
          });
          c.replaceWith(frag);
        } else if (c.nodeType === 1) walk(c);
      });
    };
    walk(root);
    return n;
  };

  const hero = $('#hero');
  if (hero) {
    const video = $('.hero__video', hero);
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
    afterReveal(() => {
      if (video.readyState >= 2) playIntro();
      else {
        video.addEventListener('loadeddata', playIntro, { once: true });
        setTimeout(() => { if (!hero.classList.contains('is-open')) playIntro(); }, 2500);
      }
    });
    $('#replay').addEventListener('click', playIntro);
    $('#pause').addEventListener('click', (e) => {
      const b = e.currentTarget, paused = video.paused;
      paused ? video.play() : video.pause();
      b.innerHTML = `<i class="fa-solid fa-${paused ? 'pause' : 'play'}"></i>`;
      b.setAttribute('aria-label', paused ? 'Pause video' : 'Play video');
    });
  }

  const translating = currentLang() !== 'en';
  document.documentElement.classList.toggle('is-translated', translating);
  if (!translating) $$('.phero h1').forEach((h) => {
    if (!h.hasAttribute('aria-label')) { h.setAttribute('aria-label', h.textContent.trim().replace(/\s+/g, ' ')); h.dataset.autoLabel = '1'; }
    h.dataset.orig = h.innerHTML;
    splitChars(h);
  });
  requestAnimationFrame(() => requestAnimationFrame(() => document.documentElement.classList.add('is-ready')));

  const BOX = '.gal__item, .phero__img, .t-photo, .pcard__img, .scard__img, .person__img, .mini a';
  const broken = (img) => img.closest(BOX)?.classList.add('img-broken');
  $$('img').forEach((img) => {
    if (img.complete && img.getAttribute('src') && !img.naturalWidth) broken(img);
    else img.addEventListener('error', () => broken(img), { once: true });
  });

  const lazyVid = $('[data-lazy-src]');
  if (lazyVid && !reduced) {
    new IntersectionObserver((es, o) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      lazyVid.src = lazyVid.dataset.lazySrc; lazyVid.play().catch(() => {}); o.disconnect();
    }), { rootMargin: '200px' }).observe(lazyVid);
  }

  if ($('#today-day')) {
    $('#today-day').textContent = now.toLocaleDateString('en-IN', { weekday: 'long' });
    $('#today-date').textContent = now.toLocaleDateString('en-IN', { day: 'numeric', month: 'short' });
  }
  const opdOpen = now.getDay() !== 0 && now.getHours() >= 9 && now.getHours() < 17;
  $$('[data-opd]').forEach((opd) => {
    opd.textContent = opdOpen ? 'OPD open now' : 'OPD closed now';
    opd.classList.toggle('is-closed', !opdOpen);
  });
  const opdText = $('#opd-text');
  if (opdText && !opdOpen) opdText.textContent = now.getDay() === 0
    ? 'Closed on Sundays — opens Monday at 9am. Emergency is open.'
    : 'Opens again at 9am (Monday to Saturday). Emergency is open now.';
  $$('[data-today]').forEach((el) => { el.textContent = now.toLocaleDateString('en-IN', { weekday: 'long' }); });
  $$('[data-day-row]').forEach((row) => { if (row.dataset.dayRow.split(',').includes(today)) row.classList.add('is-today'); });

  const countIO = new IntersectionObserver((es) => es.forEach((e) => {
    if (!e.isIntersecting) return;
    const el = e.target, end = +el.dataset.count, suf = el.dataset.suffix || '';
    countIO.unobserve(el);
    if (reduced || !end) return;
    const t0 = performance.now();
    const tick = (t) => { const p = Math.min(1, (t - t0) / 1400); el.textContent = Math.round(end * (1 - (1 - p) ** 3)) + suf; if (p < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  }), { threshold: .6 });
  $$('[data-count]').forEach((el) => countIO.observe(el));

  const REVEAL = '.sec-head, .tile, .doc, .step, .sp, .scard__body, .faq details, .grev, .pf, .emg, .book, .gsum, .tl__item, .pg-card, [data-reveal]';
  if (!reduced && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in'); io.unobserve(e.target);
    }), { rootMargin: '0px 0px -6% 0px', threshold: .06 });
    const done = (e) => {
      if (e.target !== e.currentTarget || e.propertyName !== 'translate') return;
      e.target.classList.remove('rv', 'in'); e.target.style.removeProperty('--rd');
      e.target.removeEventListener('transitionend', done);
    };
    $$(REVEAL).forEach((el) => {
      if (el.closest('dialog, .hero, .pcar__track, .menu, .rv')) return;
      const sibs = [...el.parentElement.children].filter((x) => x.matches(REVEAL));
      el.style.setProperty('--rd', Math.min(Math.max(sibs.indexOf(el), 0), 8));
      el.classList.add('rv');
      el.addEventListener('transitionend', done);
      io.observe(el);
    });
  }

  const org = $('#org-chart');
  if (org && !reduced && 'IntersectionObserver' in window) {
    org.classList.add('is-armed');
    const orgIO = new IntersectionObserver((es) => es.forEach((e) => {
      if (!e.isIntersecting) return;
      e.target.classList.add('in'); orgIO.unobserve(e.target);
    }), { rootMargin: '0px 0px -10% 0px' });
    org.querySelectorAll('[data-org]').forEach((el) => orgIO.observe(el));
  }

  const grid = $('#spec-grid'), panel = $('#spec-panel');
  if (grid && panel) {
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
        ${docs.length ? `<h4>Your doctors</h4><div class="spec__docs">${docs.slice(0, 6).map((x) => `<button type="button" data-doc="${esc(x.slug)}"><span class="av">${avatar(x)}</span>${esc(x.name)}</button>`).join('')}</div>` : ''}
        <div class="dlg__row">
          <button class="btn btn--white" data-open="dlg-book" data-pick="${esc(d.slug)}"><i class="fa-solid fa-calendar-check"></i> Book in ${esc(shortName(d.name))}</button>
          <a class="btn btn--ghost" href="${esc(DATA.base + d.slug)}">About the department</a>
        </div>`;
      if (scroll && innerWidth <= 1020) panel.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
    };
    grid.addEventListener('click', (e) => { const b = e.target.closest('.sp'); if (b) showDept(b.dataset.slug, true); });
    if (DATA.departments.length) showDept((DATA.departments[1] || DATA.departments[0]).slug);
  }

  const docCard = (d) => `
    <article class="doc" style="--tone:${d.toneVar}">
      <div class="doc__top"><span class="doc__dept">${esc(d.deptName)}</span><span class="av-lg">${avatar(d)}</span></div>
      <div class="doc__body"><h3>${esc(d.name)}</h3><span class="doc__spec">${esc(d.spec)}</span>${d.qual ? `<span class="doc__q">${esc(d.qual)}</span>` : ''}
        ${d.days.length ? `<span class="doc__days">${DAYS.slice(1).concat('Sun').map((x) => `<i${d.days.includes(x) ? ' class="on"' : ''}>${x[0]}</i>`).join('')}</span>` : ''}
        <div class="doc__btns"><button type="button" data-doc="${esc(d.slug)}">Profile</button><button type="button" class="solid" data-doc="${esc(d.slug)}" data-direct>Book</button></div>
      </div>
    </article>`;

  const filtersEl = $('#doc-filters'), docsEl = $('#docs');
  if (filtersEl && docsEl && doctors.length) {
    const groups = new Map();
    doctors.forEach((d) => { if (d.dept && !groups.has(d.dept)) groups.set(d.dept, d.deptName); });
    const FILTERS = [['all', 'All'], ...groups];
    const renderDocs = (key) => {
      const list = key === 'all' ? doctors : doctors.filter((d) => d.dept === key);
      docsEl.innerHTML = list.map(docCard).join('');
      docsEl.scrollLeft = 0;
    };
    filtersEl.innerHTML = FILTERS.map(([k, l]) => `<button type="button" data-f="${esc(k)}" aria-pressed="${k === 'all'}">${esc(l)}</button>`).join('');
    filtersEl.addEventListener('click', (e) => {
      const b = e.target.closest('[data-f]'); if (!b) return;
      $$('[data-f]', filtersEl).forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      renderDocs(b.dataset.f);
    });
    renderDocs('all');
    $$('[data-scroll]').forEach((b) => b.addEventListener('click', () => docsEl.scrollBy({ left: +b.dataset.scroll * docsEl.clientWidth * .8, behavior: reduced ? 'auto' : 'smooth' })));
  }

  const dir = $('#dir');
  if (dir) {
    const cards = $$('[data-doc-card]', dir);
    const q = $('#dir-q'), count = $('#dir-count'), empty = $('#dir-empty');
    const state = { dept: new URLSearchParams(location.search).get('department') || 'all', day: 'any', q: '' };
    const apply = () => {
      const words = state.q.toLowerCase().trim().split(/\s+/).filter(Boolean);
      const day = state.day === 'today' ? today : state.day;
      let shown = 0;
      cards.forEach((c) => {
        const ok = (state.dept === 'all' || c.dataset.dept === state.dept)
          && (day === 'any' || c.dataset.days.split(',').includes(day))
          && words.every((w) => c.dataset.q.includes(w));
        c.hidden = !ok; if (ok) shown++;
      });
      count.textContent = `Showing ${shown} of ${cards.length} doctors`;
      empty.hidden = shown > 0;
    };
    $$('[data-dir]', dir).forEach((bar) => {
      const key = bar.dataset.dir;
      $$('button', bar).forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.v === state[key])));
      bar.addEventListener('click', (e) => {
        const b = e.target.closest('button'); if (!b) return;
        state[key] = b.dataset.v;
        $$('button', bar).forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
        apply();
      });
    });
    q.addEventListener('input', () => { state.q = q.value; apply(); });
    $('#dir-reset')?.addEventListener('click', () => {
      Object.assign(state, { dept: 'all', day: 'any', q: '' }); q.value = '';
      $$('[data-dir] button', dir).forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.v === 'all' || b.dataset.v === 'any')));
      apply();
    });
    apply();
    const hash = decodeURIComponent(location.hash.slice(1));
    if (docBySlug[hash]) setTimeout(() => openDoc(docBySlug[hash]), 400);
  }

  const bookDlg = $('#dlg-book'), bookForm = bookDlg && $('form', bookDlg), bookFor = $('#book-for');
  const bookIntro = bookFor ? bookFor.textContent : '';
  const openBooking = ({ dept = '', doctor = null, note = '', slot = '' } = {}) => {
    if (!bookForm) return;
    bookForm.elements.doctor.value = doctor?.book ? doctor.slug : '';
    bookForm.elements.slot.value = slot;
    bookForm.elements.message.value = note;
    if (dept) bookForm.elements.department.value = dept;
    const where = (slot.split(' · ')[1] || '').toLowerCase();
    if (where) $$('[name="branch"]', bookForm).forEach((r) => { if (r.value.toLowerCase().includes(where)) r.checked = true; });
    bookFor.textContent = doctor ? `With ${doctor.name}${slot ? ` — ${slot}` : ''}. Reception will call to confirm.` : (note || bookIntro);
    if (!bookDlg.open) bookDlg.showModal();
  };

  let activeDoc = null;
  const docDlg = $('#dlg-doc'), slotsEl = $('#doc-slots');
  const openDoc = (d) => {
    activeDoc = d; if (!docDlg) return;
    docDlg.style.setProperty('--tone', d.toneVar);
    $('#doc-t').textContent = d.name;
    $('#doc-spec').textContent = d.spec;
    $('#doc-q').textContent = [d.qual, deptBySlug[d.dept]?.name].filter(Boolean).join(' · ');
    $('#doc-av').innerHTML = avatar(d);
    const facts = [
      d.exp ? `<span><i class="fa-solid fa-award"></i> ${d.exp}+ years</span>` : '',
      d.langs.length ? `<span><i class="fa-solid fa-language"></i> ${esc(d.langs.join(', '))}</span>` : '',
      d.fee ? `<span><i class="fa-solid fa-indian-rupee-sign"></i> ₹${d.fee.toLocaleString('en-IN')} consultation</span>` : '',
      d.days.length ? `<span><i class="fa-solid fa-calendar-days"></i> ${esc(d.days.join(', '))}</span>` : '',
    ].join('');
    $('#doc-facts').innerHTML = facts; $('#doc-facts').hidden = !facts;
    $('#doc-bio').textContent = d.bio; $('#doc-bio').hidden = !d.bio;
    $('#doc-slots-t').textContent = d.slots.length ? 'Pick an OPD slot' : `Call ${DATA.reception} for clinic times, or request a call-back.`;
    slotsEl.innerHTML = d.slots.map((s) => `<button type="button" aria-pressed="false">${esc(s)}</button>`).join('');
    const prof = $('#doc-profile');
    if (dir) { prof.textContent = 'Close'; prof.href = '#'; prof.setAttribute('data-close', ''); }
    else { prof.textContent = 'All doctors'; prof.href = `${DATA.base}doctors#${encodeURIComponent(d.slug)}`; }
    if (!docDlg.open) docDlg.showModal();
  };
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-doc]'); if (!b) return;
    const d = docBySlug[b.dataset.doc]; if (!d) return;
    e.preventDefault();
    if (b.hasAttribute('data-direct')) { openBooking({ dept: d.dept, doctor: d }); return; }
    openDoc(d);
  });
  slotsEl?.addEventListener('click', (e) => {
    const b = e.target.closest('button'); if (!b) return;
    $$('button', slotsEl).forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
  });
  $('#doc-book')?.addEventListener('click', () => {
    const slot = $('[aria-pressed="true"]', slotsEl);
    docDlg.close();
    openBooking({ dept: activeDoc.dept, doctor: activeDoc, slot: slot ? slot.textContent : '' });
  });

  const stackCards = $$('.scard');
  if (stackCards.length > 1 && !reduced) {
    const onScroll = () => {
      stackCards.forEach((c, i) => {
        const next = stackCards[i + 1]; if (!next) return;
        const a = c.getBoundingClientRect(), b = next.getBoundingClientRect();
        const p = Math.max(0, Math.min(1, 1 - (b.top - a.top) / a.height));
        c.style.transform = `scale(${1 - p * .06})`;
        c.style.filter = `brightness(${1 - p * .25})`;
      });
    };
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  const rupee = (v) => '₹' + v.toLocaleString('en-IN');
  const testsEl = $('#tests');
  if (testsEl) {
    const renderTests = (q = '') => {
      const words = q.toLowerCase().trim().split(/\s+/).filter(Boolean);
      const alias = { sugar: 'hba1c', cholesterol: 'lipid' };
      const list = DATA.tests.filter(([name]) => words.every((w) => name.toLowerCase().includes(alias[w] || w)));
      testsEl.innerHTML = list.length
        ? list.map(([name, icon, price, offer]) => `<div class="test"><i class="fa-solid ${esc(icon)}"></i><b>${esc(name)}</b><span>${offer ? `<s>${rupee(price)}</s>${rupee(offer)}` : rupee(price)}</span></div>`).join('')
        : `<p class="tests__empty">No test called “${esc(q)}” on the list yet. Call reception on ${esc(DATA.reception)} — the lab runs many more tests than shown here.</p>`;
    };
    renderTests();
    $('#test-q').addEventListener('input', (e) => renderTests(e.target.value));
  }

  const options = [['', 'Not sure — help me choose'], ['health-check', 'Health check-up'], ...DATA.departments.map((d) => [d.slug, d.name])];
  $$('[data-dept-select]').forEach((s) => {
    const pre = s.dataset.value || '';
    s.innerHTML = options.map(([v, l]) => `<option value="${esc(v)}"${v === pre ? ' selected' : ''}>${esc(l)}</option>`).join('');
  });
  $$('[data-doctor-select]').forEach((s) => {
    const dept = s.form?.elements.department;
    const pre = s.dataset.value || '';
    const fill = () => {
      const d = dept?.value || '';
      const list = doctors.filter((x) => x.book && (!d || d === 'health-check' || x.dept === d));
      s.innerHTML = `<option value="">Any available doctor</option>` + list.map((x) => `<option value="${esc(x.slug)}"${x.slug === pre ? ' selected' : ''}>${esc(x.name)} — ${esc(x.spec)}</option>`).join('');
    };
    fill(); dept?.addEventListener('change', fill);
  });
  const isoToday = new Date(now.getTime() - now.getTimezoneOffset() * 6e4).toISOString().slice(0, 10);
  $$('[data-min-today]').forEach((i) => { i.min = isoToday; });

  const PARTNERS = DATA.partners;
  const schemes = PARTNERS.filter((p) => p.type === 'scheme');
  const insurers = PARTNERS.filter((p) => p.type !== 'scheme');
  const typeLabel = (p) => (p.type === 'scheme' ? 'Govt. scheme' : p.type);

  if ($('#pt-schemes')) $('#pt-schemes').innerHTML = schemes.map((p) => `
    <article class="tile pt-scheme" style="background:${p.tone}">
      <span class="pt-scheme__tag">Govt. scheme</span>
      <span class="pt-scheme__logo"><img src="${esc(p.logo)}" alt="${esc(p.name)} logo" loading="lazy"></span>
      <h3>${esc(p.name)}</h3><p>${esc(p.note)}</p>
    </article>`).join('');
  if ($('#pt-ins')) $('#pt-ins').innerHTML = insurers.map((p, i) => `
    <div class="pc" style="--tone:${TONES[i % 4]}">
      <span class="pc__logo"><img src="${esc(p.logo)}" alt="${esc(p.name)} logo" loading="lazy"></span>
      <span><b>${esc(p.name)}</b><small>${p.now ? esc(p.now) + ' · ' : ''}${esc(p.type)}</small></span>
    </div>`).join('');
  $$('[data-partner-track]').forEach((track) => {
    const item = (p, hidden) => `<span class="marquee__item marquee__item--logo"${hidden ? ' aria-hidden="true"' : ''}><img src="${esc(p.logo)}" alt="${hidden ? '' : esc(p.name)}" loading="lazy"></span>`;
    track.innerHTML = PARTNERS.map((p) => item(p)).join('') + PARTNERS.map((p) => item(p, true)).join('');
  });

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

  loopCarousel({
    root: $('#pcar'), track: $('#pcar-track'), dots: $('#pcar-dots'), arrows: $$('[data-pc]'),
    items: PARTNERS, label: (p) => p.name,
    render: (p, i, clone) => `
      <article class="plogo" style="--tone:${p.tone || TONES[i % 4]}"${clone ? ' aria-hidden="true"' : ''}>
        <div class="plogo__art"><img src="${esc(p.logo)}" alt="${clone ? '' : esc(p.name) + ' logo'}" loading="lazy"></div>
        <div class="plogo__foot"><span><b>${esc(p.name)}</b>${p.now ? `<em>${esc(p.now)}</em>` : ''}</span><small>${typeLabel(p)}</small></div>
      </article>`,
  });

  const starRow = (v, max = 5) => `<span class="stars" style="--fill:${(v / max) * 100}%" role="img" aria-label="${v} out of ${max} stars"><span>★★★★★</span><span aria-hidden="true">★★★★★</span></span>`;
  $$('[data-rating]').forEach((el) => { el.innerHTML = starRow(+el.dataset.rating); });
  loopCarousel({
    root: $('#gcar'), track: $('#gcar-track'), dots: $('#gcar-dots'), arrows: $$('[data-gr]'),
    items: DATA.reviews, label: (r) => `Review by ${r.name}`, every: 4200,
    render: (r, i, clone) => `
      <article class="grev"${clone ? ' aria-hidden="true"' : ''}>
        <header>
          <span class="grev__av" style="background:${TONES[i % 4]}">${esc(r.name[0])}</span>
          <span class="grev__who"><b>${esc(r.name)}</b><small>${esc(r.when)}</small></span>
        </header>
        ${starRow(r.stars)}
        <p>${esc(r.text)}</p>
      </article>`,
  });

  const insSel = $('#ins-type');
  if (insSel) {
    insSel.innerHTML =
      `<optgroup label="Government schemes">${schemes.map((p) => `<option>${esc(p.name)}</option>`).join('')}</optgroup>` +
      `<optgroup label="Insurers & TPAs">${insurers.map((p) => `<option>${esc(p.name)}</option>`).join('')}</optgroup>` +
      '<optgroup label="Other"><option value="other">A different insurer</option><option value="self">No insurance — paying myself</option></optgroup>';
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
  }

  document.addEventListener('click', (e) => {
    const close = e.target.closest('[data-close]');
    if (close) { if (close.tagName === 'A') e.preventDefault(); close.closest('dialog')?.close(); }
    const open = e.target.closest('[data-open]');
    if (!open) return;
    if (open.dataset.open === 'dlg-book') { e.preventDefault(); openBooking({ dept: open.dataset.pick, note: open.dataset.note }); return; }
    const dlg = $('#' + open.dataset.open);
    if (dlg && !dlg.open) { e.preventDefault(); dlg.showModal(); }
  });
  $$('dialog').forEach((d) => d.addEventListener('click', (e) => { if (e.target === d && $('.dlg__x', d)) d.close(); }));
  if (location.hash === '#book' && !$('#book')) openBooking();

  const offer = $('#dlg-offer');
  if (offer) {
    const freq = offer.dataset.frequency || 'session';
    const days = /^days:(\d+)$/.exec(freq);
    const seen = days ? +store.get('tsh-offer') : store.get('tsh-offer', sessionStorage);
    const due = freq === 'always' || (days ? !seen || Date.now() - seen > days[1] * 864e5 : !seen);
    if (due) setTimeout(() => {
      if ($('dialog[open]') || menu?.classList.contains('open')) return;
      offer.showModal();
      days ? store.set('tsh-offer', String(Date.now())) : store.set('tsh-offer', '1', sessionStorage);
    }, 7000);
  }

  const cookie = $('#cookie');
  if (cookie) {
    const seen = +store.get('tsh-cookie') || 0;
    if (!seen || Date.now() - seen > (+cookie.dataset.days || 180) * 864e5) {
      cookie.hidden = false;
      requestAnimationFrame(() => cookie.classList.add('show'));
    }
    $$('[data-cookie]', cookie).forEach((b) => b.addEventListener('click', () => {
      store.set('tsh-cookie', String(Date.now())); store.set('tsh-cookie-choice', b.dataset.cookie);
      cookie.classList.remove('show'); setTimeout(() => { cookie.hidden = true; }, 400);
    }));
  }

  $$('[data-chips]').forEach((bar) => {
    const target = $(bar.dataset.chips); if (!target) return;
    const items = $$('[data-cat]', target);
    const empty = $('[data-chips-empty]', target.parentElement);
    bar.addEventListener('click', (e) => {
      const b = e.target.closest('button'); if (!b) return;
      $$('button', bar).forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      let shown = 0;
      items.forEach((it) => { const ok = b.dataset.v === 'all' || it.dataset.cat.split(' ').includes(b.dataset.v); it.hidden = !ok; if (ok) shown++; });
      if (empty) empty.hidden = shown > 0;
    });
  });

  $$('[data-search]').forEach((input) => {
    const target = $(input.dataset.search); if (!target) return;
    const items = $$('[data-text]', target);
    const empty = $('[data-chips-empty]', target.parentElement);
    input.addEventListener('input', () => {
      const words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
      let shown = 0;
      items.forEach((it) => { it.hidden = !words.every((w) => it.dataset.text.includes(w)); if (!it.hidden) shown++; });
      if (empty) empty.hidden = shown > 0;
    });
  });

  const lb = $('#lightbox');
  if (lb) {
    const img = $('img', lb), cap = $('figcaption', lb), frame = $('iframe', lb), vid = $('video', lb);
    let list = [], at = 0;
    const show = (i) => {
      at = (i + list.length) % list.length;
      const a = list[at];
      const yt = a.dataset.video, mp4 = a.dataset.mp4;
      frame.hidden = !yt; vid.hidden = !mp4; img.hidden = !!(yt || mp4);
      frame.src = yt || 'about:blank';
      vid.pause();
      if (mp4) { vid.src = mp4; vid.play().catch(() => {}); } else vid.removeAttribute('src');
      if (!yt && !mp4) { img.src = a.href; img.alt = a.dataset.caption || ''; }
      cap.textContent = a.dataset.caption || '';
    };
    document.addEventListener('click', (e) => {
      const a = e.target.closest('[data-lightbox]'); if (!a) return;
      e.preventDefault();
      list = $$('[data-lightbox]').filter((x) => !x.closest('[hidden]'));
      show(list.indexOf(a)); lb.showModal();
    });
    $$('[data-lb]', lb).forEach((b) => b.addEventListener('click', () => show(at + +b.dataset.lb)));
    lb.addEventListener('close', () => { frame.src = 'about:blank'; vid.pause(); });
    addEventListener('keydown', (e) => { if (!lb.open) return; if (e.key === 'ArrowRight') show(at + 1); if (e.key === 'ArrowLeft') show(at - 1); });
  }

  $$('[data-share]').forEach((b) => b.addEventListener('click', async () => {
    const data = { title: document.title, url: location.href };
    try { if (navigator.share) await navigator.share(data); else { await navigator.clipboard.writeText(location.href); toast('Link copied'); } } catch { /* cancelled */ }
  }));

  $$('[data-form]').forEach((f) => f.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!f.reportValidity()) return;
    const body = new FormData(f);
    if (body.get('department') === 'health-check') {
      body.set('department', '');
      body.set('message', ['Health check-up', body.get('message')].filter(Boolean).join(' — '));
    }
    const btn = $('button[type="submit"]', f); btn.disabled = true;
    let note = $('.form__err', f);
    if (!note) { note = document.createElement('p'); note.className = 'form__err full'; note.setAttribute('role', 'alert'); btn.before(note); }
    note.hidden = true;
    const fail = (msg) => { note.textContent = msg; note.hidden = false; };
    fetch(f.action, { method: 'POST', body, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then((res) => res.json().catch(() => ({})).then((data) => ({ res, data })))
      .then(({ res, data }) => {
        if (res.ok) {
          f.closest('dialog')?.close(); f.reset();
          const done = f.dataset.done;
          toast(done || `Request sent${body.get('branch') ? ` for ${body.get('branch')}` : ''}. Reception will call you back within two working hours.`);
          const ok = f.parentElement.querySelector('[data-form-ok]');
          if (ok) { ok.hidden = false; f.hidden = true; }
          return;
        }
        const err = data.error || {}, fields = err.fields || {}, first = Object.keys(fields)[0];
        fail(first ? fields[first] : (err.message || `Something went wrong — please call ${DATA.reception}.`));
      })
      .catch(() => fail(`Could not reach the server — please call ${DATA.reception}.`))
      .finally(() => { btn.disabled = false; });
  }));

  const LEAFLET = 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/';
  const loadLeaflet = () => loadLeaflet.p || (loadLeaflet.p = new Promise((ok, no) => {
    const css = document.createElement('link');
    css.rel = 'stylesheet'; css.href = `${LEAFLET}leaflet.min.css`;
    document.head.append(css);
    const js = document.createElement('script');
    js.src = `${LEAFLET}leaflet.min.js`; js.onload = () => ok(window.L); js.onerror = no;
    document.head.append(js);
  }));
  const drawMap = (el) => loadLeaflet().then((L) => {
    const pins = JSON.parse(el.dataset.branchMap);
    const map = L.map(el, { scrollWheelZoom: false, attributionControl: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    const markers = pins.map((p, i) => L.marker([p.lat, p.lng], {
      title: p.name,
      icon: L.divIcon({ className: '', html: `<span class="bmap__pin${i ? ' bmap__pin--alt' : ''}"><i class="fa-solid fa-hospital"></i></span>`, iconSize: [38, 38], iconAnchor: [19, 38], popupAnchor: [0, -34] }),
    }).addTo(map).bindTooltip(esc(p.name.replace(/^(The )?Sun Hospital\s*/, '').replace(/[()]/g, '') || p.name), { permanent: true, direction: 'top', offset: [0, -36], className: 'bmap__tag' })
      .bindPopup(`<b>${esc(p.name)}</b><br>${esc(p.address)}<br><a href="${esc(p.href)}" target="_blank" rel="noopener">Directions</a>`));
    map.fitBounds(L.featureGroup(markers).getBounds(), { padding: [48, 48], maxZoom: 16 });
  }).catch(() => { el.innerHTML = `<p class="bmap__err">Map could not load.</p>`; });
  const maps = $$('[data-branch-map]');
  if (maps.length) {
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => entries.forEach((e) => { if (e.isIntersecting) { io.unobserve(e.target); drawMap(e.target); } }), { rootMargin: '300px' });
      maps.forEach((m) => io.observe(m));
    } else maps.forEach(drawMap);
  }
})();

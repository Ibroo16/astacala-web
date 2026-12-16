/* ==========================================================
   Command palette (Ctrl+K / ⌘K / tombol "/")
   Cari halaman, kartu, misi, dan aksi cepat dari mana saja.
   Daftar halaman dikirim server (script#palette-data), kartu & misi
   diambil dari REST API saat palette pertama kali dibuka.
   ========================================================== */
(function () {
    'use strict';

    const dataEl = document.getElementById('palette-data');
    if (!dataEl) return;
    let cfg;
    try { cfg = JSON.parse(dataEl.textContent); } catch (e) { return; }

    const isMac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent);
    const RECENT_KEY = 'jejak-palette-recent';
    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const norm = (s) => String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

    const ICONS = {
        page: '<path d="M6 3h9l5 5v13H6z"/><path d="M15 3v5h5"/>',
        card: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6"/>',
        mission: '<path d="M3 20 10 8l4 6 3-4 4 10z"/><path d="M10 8V3l5 2-5 2"/>',
        action: '<path d="M13 3 5 14h6l-1 7 8-11h-6z"/>',
        recent: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    };
    const icon = (k) => `<svg viewBox="0 0 24 24" aria-hidden="true">${ICONS[k] || ICONS.page}</svg>`;

    // ---------- Item dasar dari server ----------
    let items = (cfg.pages || []).map((p) => ({ ...p, group: 'Halaman', kind: 'page' }));
    items = items.concat((cfg.actions || []).map((a) => ({ ...a, group: 'Aksi', kind: 'action' })));
    items.push(
        { group: 'Aksi', kind: 'action', title: 'Salin link halaman ini', hint: 'Bagikan ke WhatsApp', run: 'copy-link', keywords: 'share bagikan url' },
        { group: 'Aksi', kind: 'action', title: 'Kembali ke atas halaman', run: 'top', keywords: 'scroll atas' },
    );

    let loaded = false, loading = null;
    function loadRemote() {
        if (loaded) return Promise.resolve();
        if (loading) return loading;
        const get = (path) => fetch(cfg.api + path, { headers: { Accept: 'application/json' } }).then((r) => r.json()).then((b) => b.data || []).catch(() => []);
        loading = Promise.all([get('/cards?per_page=100'), get('/missions?active=1&per_page=100')]).then(([cards, missions]) => {
            cards.forEach((c) => items.push({
                group: 'Kartu', kind: 'card', title: c.name,
                hint: (c.type_label || c.type) + (c.rarity ? ' · ' + '★'.repeat(c.rarity) : ''),
                url: cfg.cardUrl.replace('__ID__', c.id), img: c.image_url,
                keywords: [c.type, c.type_label, c.effect, c.ability].join(' '),
            }));
            missions.forEach((m) => items.push({
                group: 'Misi', kind: 'mission', title: m.title,
                hint: 'Pos ' + m.pos + (m.category_label ? ' · ' + m.category_label : ''),
                url: cfg.mapUrl + '#pos-' + m.pos,
                keywords: [m.description, m.objective, 'pos ' + m.pos].join(' '),
            }));
            loaded = true;
        });
        return loading;
    }

    // ---------- Pencocokan ----------
    function score(item, q) {
        const t = norm(item.title), k = norm(item.keywords || '') + ' ' + norm(item.hint || '') + ' ' + norm(item.group);
        if (!q) return 1;
        if (t === q) return 1000;
        if (t.startsWith(q)) return 800 - t.length;
        const words = t.split(/\s+/);
        if (words.some((w) => w.startsWith(q))) return 600 - t.length;
        if (t.includes(q)) return 400 - t.indexOf(q);
        if (k.includes(q)) return 200;
        // cocok berurutan, contoh "spgk" -> "Sepatu Gunung Kilat"
        let i = 0;
        for (const ch of t) if (ch === q[i]) i++;
        return i === q.length ? 100 - t.length / 10 : 0;
    }

    function highlight(text, q) {
        if (!q) return esc(text);
        const n = norm(text), at = n.indexOf(q);
        if (at < 0) return esc(text);
        return esc(text.slice(0, at)) + '<mark>' + esc(text.slice(at, at + q.length)) + '</mark>' + esc(text.slice(at + q.length));
    }

    // ---------- Tampilan ----------
    const root = document.createElement('div');
    root.className = 'cmdk';
    root.hidden = true;
    root.innerHTML = `
        <div class="cmdk__backdrop" data-close></div>
        <div class="cmdk__box" role="dialog" aria-modal="true" aria-label="Pencarian cepat">
            <div class="cmdk__search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input type="text" placeholder="Cari kartu, misi, halaman, atau aksi…" aria-label="Kata pencarian"
                       autocomplete="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="cmdk-list">
                <kbd data-close>esc</kbd>
            </div>
            <ul class="cmdk__list" id="cmdk-list" role="listbox"></ul>
            <div class="cmdk__foot">
                <span><kbd>↑</kbd><kbd>↓</kbd> pilih</span><span><kbd>↵</kbd> buka</span><span><kbd>esc</kbd> tutup</span>
                <span class="cmdk__brand">Jejak di Atas Langit</span>
            </div>
        </div>`;
    document.body.appendChild(root);
    const input = root.querySelector('input');
    const list = root.querySelector('.cmdk__list');
    let results = [], active = 0, lastFocus = null;

    const recent = () => { try { return JSON.parse(localStorage.getItem(RECENT_KEY) || '[]'); } catch (e) { return []; } };
    const remember = (it) => {
        if (!it.url) return;
        try {
            const r = recent().filter((x) => x.url !== it.url);
            r.unshift({ title: it.title, url: it.url, hint: it.hint, kind: it.kind });
            localStorage.setItem(RECENT_KEY, JSON.stringify(r.slice(0, 5)));
        } catch (e) { /* abaikan */ }
    };

    function render() {
        const q = norm(input.value.trim());
        let groups;
        if (!q) {
            const r = recent().map((x) => ({ ...x, group: 'Terakhir dibuka', kind: 'recent' }));
            groups = [...r, ...items.filter((i) => i.kind === 'page' || i.kind === 'action')];
        } else {
            groups = items.map((i) => ({ i, s: score(i, q) })).filter((x) => x.s > 0)
                .sort((a, b) => b.s - a.s).slice(0, 40).map((x) => x.i);
        }
        // urutkan per grup sesuai kemunculan pertama
        const order = [];
        groups.forEach((g) => { if (!order.includes(g.group)) order.push(g.group); });
        results = order.flatMap((g) => groups.filter((x) => x.group === g));
        active = Math.min(active, Math.max(0, results.length - 1));

        if (!results.length) {
            list.innerHTML = `<li class="cmdk__empty">${loaded ? 'Tidak ada hasil untuk “' + esc(input.value) + '”.' : 'Memuat data kartu & misi…'}</li>`;
            return;
        }
        let html = '', last = null;
        results.forEach((it, idx) => {
            if (it.group !== last) { html += `<li class="cmdk__group" role="presentation">${esc(it.group)}</li>`; last = it.group; }
            html += `<li class="cmdk__item${idx === active ? ' is-active' : ''}" role="option" id="cmdk-${idx}" data-idx="${idx}" aria-selected="${idx === active}">
                ${it.img ? `<img src="${esc(it.img)}" alt="" loading="lazy">` : `<span class="cmdk__icon cmdk__icon--${it.kind}">${icon(it.kind)}</span>`}
                <span class="cmdk__text"><strong>${highlight(it.title, q)}</strong>${it.hint ? `<small>${esc(it.hint)}</small>` : ''}</span>
                ${it.shortcut ? `<kbd>${esc(it.shortcut)}</kbd>` : '<span class="cmdk__go">↵</span>'}
            </li>`;
        });
        list.innerHTML = html;
        input.setAttribute('aria-activedescendant', 'cmdk-' + active);
        const el = list.querySelector('.is-active');
        if (el) el.scrollIntoView({ block: 'nearest' });
    }

    function run(it) {
        if (!it) return;
        remember(it);
        if (it.run === 'copy-link') {
            (navigator.clipboard ? navigator.clipboard.writeText(location.href) : Promise.reject()).then(
                () => flash('Link disalin ✓'), () => flash('Salin link: ' + location.href));
            close(); return;
        }
        if (it.run === 'top') { close(); scrollTo({ top: 0, behavior: 'smooth' }); return; }
        if (it.run === 'logout') { const f = document.querySelector('form[action$="/logout"]'); close(); if (f) f.submit(); return; }
        if (it.url) {
            close();
            if (it.download) { const a = document.createElement('a'); a.href = it.url; a.download = ''; a.dataset.noLoader = ''; document.body.appendChild(a); a.click(); a.remove(); return; }
            const a = document.createElement('a'); a.href = it.url; document.body.appendChild(a); a.click(); a.remove();
        }
    }

    function flash(msg) {
        const t = document.createElement('div');
        t.className = 'cmdk-flash'; t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(() => t.classList.add('is-out'), 1600);
        setTimeout(() => t.remove(), 2100);
    }

    function open() {
        if (!root.hidden) return;
        lastFocus = document.activeElement;
        root.hidden = false;
        document.documentElement.classList.add('cmdk-open');
        input.value = ''; active = 0;
        render();
        requestAnimationFrame(() => { root.classList.add('is-open'); input.focus(); });
        loadRemote().then(render);
    }
    function close() {
        if (root.hidden) return;
        root.classList.remove('is-open');
        document.documentElement.classList.remove('cmdk-open');
        setTimeout(() => { root.hidden = true; }, 160);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    input.addEventListener('input', () => { active = 0; render(); });
    input.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') { e.preventDefault(); active = (active + 1) % Math.max(1, results.length); render(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); active = (active - 1 + results.length) % Math.max(1, results.length); render(); }
        else if (e.key === 'Enter') { e.preventDefault(); run(results[active]); }
        else if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'Tab') { e.preventDefault(); }
    });
    list.addEventListener('mousemove', (e) => {
        const li = e.target.closest('.cmdk__item');
        if (li && Number(li.dataset.idx) !== active) { active = Number(li.dataset.idx); render(); }
    });
    list.addEventListener('click', (e) => { const li = e.target.closest('.cmdk__item'); if (li) run(results[Number(li.dataset.idx)]); });
    root.addEventListener('click', (e) => { if (e.target.closest('[data-close]')) close(); });

    document.addEventListener('keydown', (e) => {
        const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName) || document.activeElement?.isContentEditable;
        if ((e.key === 'k' || e.key === 'K') && (e.metaKey || e.ctrlKey)) { e.preventDefault(); root.hidden ? open() : close(); }
        else if (e.key === '/' && !typing && root.hidden) { e.preventDefault(); open(); }
    });

    // tombol "Cari" di menu atas
    document.querySelectorAll('[data-cmdk-open]').forEach((b) => {
        const k = b.querySelector('[data-cmdk-key]');
        if (k) k.textContent = isMac ? '⌘K' : 'Ctrl K';
        b.addEventListener('click', (e) => { e.preventDefault(); open(); });
    });

    // siapkan data saat mouse mendekati tombol supaya terasa instan
    document.querySelectorAll('[data-cmdk-open]').forEach((b) => b.addEventListener('pointerenter', () => loadRemote(), { once: true }));
})();
